<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Locadora\Compartilhado\Dominio\AgregadoRaiz;
use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\Identificador;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Locacao\Dominio\Evento\LocacaoCancelada;
use Locadora\Locacao\Dominio\Evento\LocacaoReservada;
use Locadora\Locacao\Dominio\Evento\NaoComparecimentoRegistrado;
use Locadora\Locacao\Dominio\Evento\PagamentoRegistrado;
use Locadora\Locacao\Dominio\Evento\VeiculoDevolvido;
use Locadora\Locacao\Dominio\Evento\VeiculoRetirado;

/**
 * Agregado raiz da locação, da reserva ao encerramento.
 *
 *   reservada ──retirar──> em_andamento ──devolver──> encerrada
 *       ├──cancelar──────> cancelada
 *       └──não veio──────> nao_compareceu
 *
 * A soma dos itens é sempre o valor da locação: começa com o previsto na reserva e
 * recebe os acréscimos da devolução, ou é trocada pela multa se a locação não acontecer.
 */
class Locacao extends AgregadoRaiz
{
    private const DIARIAS_MAXIMAS = 365;
    private const HORAS_DE_ANTECEDENCIA = 2;

    private string $id;
    /** Código curto para o balcão e para o cliente, ex.: K7M2QX9P. */
    private string $codigo;
    private string $clienteId;
    private string $categoriaId;
    /** Definido só na retirada. */
    private ?string $veiculoId = null;
    private Periodo $periodo;
    private TarifaContratada $tarifa;
    private StatusLocacao $status = StatusLocacao::Reservada;
    private \DateTimeImmutable $reservadaEm;
    private ?string $motivoCancelamento = null;
    /** @var Collection<int, ItemDaFatura> */
    private Collection $itens;
    /** @var Collection<int, Vistoria> */
    private Collection $vistorias;
    /** @var Collection<int, Pagamento> */
    private Collection $pagamentos;

    private function __construct()
    {
        $this->itens = new ArrayCollection();
        $this->vistorias = new ArrayCollection();
        $this->pagamentos = new ArrayCollection();
    }

    /** @param list<AdicionalEscolhido> $adicionais */
    public static function reservar(
        string $clienteId,
        string $categoriaId,
        Periodo $periodo,
        TarifaContratada $tarifa,
        array $adicionais,
        PoliticaDeCobranca $politica,
        \DateTimeImmutable $agora,
    ): self {
        // Folga de uma hora para o atendimento de balcão, em que a retirada é "agora".
        if ($periodo->inicio() < $agora->modify('-1 hour')) {
            throw new RegraViolada('retirada_no_passado', 'A retirada não pode ser no passado.');
        }
        if ($periodo->diarias($politica->toleranciaMinutos) > self::DIARIAS_MAXIMAS) {
            throw new RegraViolada('periodo_muito_longo', sprintf('A locação pode ter no máximo %d diárias.', self::DIARIAS_MAXIMAS));
        }

        $locacao = new self();
        $locacao->id = Identificador::novo();
        $locacao->codigo = self::gerarCodigo();
        $locacao->clienteId = $clienteId;
        $locacao->categoriaId = $categoriaId;
        $locacao->periodo = $periodo;
        $locacao->tarifa = $tarifa;
        $locacao->reservadaEm = $agora;
        $locacao->cobrar($politica->daReserva($periodo, $tarifa, $adicionais));
        $locacao->registrar(new LocacaoReservada($locacao->id, $agora, $locacao->codigo, $locacao->total()->centavos()));

        return $locacao;
    }

    public function retirar(string $veiculoId, string $placa, int $quilometragem, int $combustivel, string $observacoes, \DateTimeImmutable $agora): void
    {
        $this->exigir(StatusLocacao::Reservada, 'retirar o veículo');
        if ($agora < $this->periodo->inicio()->modify(sprintf('-%d hours', self::HORAS_DE_ANTECEDENCIA))) {
            throw new RegraViolada('retirada_antecipada', sprintf('A retirada só pode ser feita a partir de %d horas antes do horário reservado.', self::HORAS_DE_ANTECEDENCIA));
        }
        if ($agora >= $this->periodo->fim()) {
            throw new RegraViolada('reserva_expirada', 'O período desta reserva já terminou.');
        }

        $this->vistorias->add(new Vistoria($this, TipoVistoria::Retirada, $quilometragem, $combustivel, $observacoes, $agora));
        $this->veiculoId = $veiculoId;
        $this->status = StatusLocacao::EmAndamento;
        $this->registrar(new VeiculoRetirado($this->id, $agora, $veiculoId, $placa));
    }

    /** @param list<Avaria> $avarias */
    public function devolver(int $quilometragem, int $combustivel, string $observacoes, array $avarias, PoliticaDeCobranca $politica, \DateTimeImmutable $agora): void
    {
        $this->exigir(StatusLocacao::EmAndamento, 'devolver o veículo');
        $saida = $this->vistoria(TipoVistoria::Retirada) ?? throw new \LogicException('Locação em andamento sem vistoria de retirada.');
        if ($quilometragem < $saida->quilometragem()) {
            throw new RegraViolada('quilometragem_invalida', "A quilometragem não pode ser menor que a da retirada ({$saida->quilometragem()} km).");
        }

        $volta = new Vistoria($this, TipoVistoria::Devolucao, $quilometragem, $combustivel, $observacoes, $agora);
        $this->vistorias->add($volta);
        $this->cobrar($politica->daDevolucao($this->periodo, $this->tarifa, $saida, $volta, $avarias));
        $this->status = StatusLocacao::Encerrada;
        $this->registrar(new VeiculoDevolvido($this->id, $agora, (string) $this->veiculoId, $quilometragem - $saida->quilometragem(), $this->total()->centavos()));
    }

    public function cancelar(string $motivo, PoliticaDeCobranca $politica, \DateTimeImmutable $agora): void
    {
        $this->exigir(StatusLocacao::Reservada, 'cancelar');
        $this->trocarFaturaPor($politica->doCancelamento($this->periodo, $this->tarifa, $agora));
        $this->motivoCancelamento = trim($motivo);
        $this->status = StatusLocacao::Cancelada;
        $this->registrar(new LocacaoCancelada($this->id, $agora, $this->motivoCancelamento, $this->total()->centavos()));
    }

    public function registrarNaoComparecimento(PoliticaDeCobranca $politica, \DateTimeImmutable $agora): void
    {
        $this->exigir(StatusLocacao::Reservada, 'registrar o não comparecimento');
        if ($agora < $this->periodo->inicio()->modify("+{$politica->toleranciaMinutos} minutes")) {
            throw new RegraViolada('dentro_da_tolerancia', "O não comparecimento só pode ser registrado {$politica->toleranciaMinutos} minutos após o horário da retirada.");
        }
        $this->trocarFaturaPor($politica->doNaoComparecimento($this->tarifa));
        $this->status = StatusLocacao::NaoCompareceu;
        $this->registrar(new NaoComparecimentoRegistrado($this->id, $agora, $this->total()->centavos()));
    }

    public function registrarPagamento(FormaDePagamento $forma, Dinheiro $valor, \DateTimeImmutable $agora): void
    {
        $this->exigirValorPositivo($valor);
        if ($valor->maiorQue($this->saldo())) {
            throw new RegraViolada('pagamento_acima_do_saldo', "O pagamento passa do saldo em aberto ({$this->saldo()->formatado()}).");
        }
        $this->lancar($forma, $valor, $agora);
    }

    /** Devolve ao cliente o que foi pago a mais, por exemplo depois de um cancelamento. */
    public function registrarReembolso(FormaDePagamento $forma, Dinheiro $valor, \DateTimeImmutable $agora): void
    {
        $this->exigirValorPositivo($valor);
        $aDevolver = Dinheiro::zero()->subtrair($this->saldo());
        if ($valor->maiorQue($aDevolver)) {
            throw new RegraViolada('reembolso_acima_do_devido', 'O reembolso passa do valor que o cliente tem a receber.');
        }
        $this->lancar($forma, Dinheiro::zero()->subtrair($valor), $agora);
    }

    public function total(): Dinheiro
    {
        return Cobranca::somar($this->itens);
    }

    public function pago(): Dinheiro
    {
        $pago = Dinheiro::zero();
        foreach ($this->pagamentos as $pagamento) {
            $pago = $pago->somar($pagamento->valor());
        }

        return $pago;
    }

    /** Positivo: o cliente deve. Negativo: a locadora deve devolver. */
    public function saldo(): Dinheiro
    {
        return $this->total()->subtrair($this->pago());
    }

    public function pertenceA(string $clienteId): bool
    {
        return $this->clienteId === $clienteId;
    }

    private function lancar(FormaDePagamento $forma, Dinheiro $valor, \DateTimeImmutable $agora): void
    {
        $this->pagamentos->add(new Pagamento($this, $forma, $valor, $agora));
        $this->registrar(new PagamentoRegistrado($this->id, $agora, $forma->value, $valor->centavos()));
    }

    /** @param list<Cobranca> $linhas */
    private function cobrar(array $linhas): void
    {
        foreach ($linhas as $linha) {
            $this->itens->add(new ItemDaFatura($this, $linha));
        }
    }

    /** @param list<Cobranca> $linhas */
    private function trocarFaturaPor(array $linhas): void
    {
        $this->itens->clear();
        $this->cobrar($linhas);
    }

    private function exigir(StatusLocacao $esperado, string $acao): void
    {
        if ($this->status !== $esperado) {
            throw new RegraViolada('status_invalido', "Não é possível $acao: a locação está com status \"{$this->status->rotulo()}\".");
        }
    }

    private function exigirValorPositivo(Dinheiro $valor): void
    {
        if ($valor->centavos() <= 0) {
            throw new RegraViolada('valor_invalido', 'O valor precisa ser maior que zero.');
        }
    }

    /** Sem 0/O e 1/I, para ditar por telefone. Um código repetido é barrado pelo índice único. */
    private static function gerarCodigo(): string
    {
        $letras = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $codigo = '';
        for ($i = 0; $i < 8; ++$i) {
            $codigo .= $letras[random_int(0, strlen($letras) - 1)];
        }

        return $codigo;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function codigo(): string
    {
        return $this->codigo;
    }

    public function clienteId(): string
    {
        return $this->clienteId;
    }

    public function categoriaId(): string
    {
        return $this->categoriaId;
    }

    public function veiculoId(): ?string
    {
        return $this->veiculoId;
    }

    public function periodo(): Periodo
    {
        return $this->periodo;
    }

    public function tarifa(): TarifaContratada
    {
        return $this->tarifa;
    }

    public function status(): StatusLocacao
    {
        return $this->status;
    }

    public function reservadaEm(): \DateTimeImmutable
    {
        return $this->reservadaEm;
    }

    public function motivoCancelamento(): ?string
    {
        return $this->motivoCancelamento;
    }

    /** @return list<ItemDaFatura> */
    public function itens(): array
    {
        return array_values($this->itens->toArray());
    }

    /** @return list<Pagamento> */
    public function pagamentos(): array
    {
        return array_values($this->pagamentos->toArray());
    }

    public function vistoria(TipoVistoria $tipo): ?Vistoria
    {
        foreach ($this->vistorias as $vistoria) {
            if ($vistoria->tipo() === $tipo) {
                return $vistoria;
            }
        }

        return null;
    }
}
