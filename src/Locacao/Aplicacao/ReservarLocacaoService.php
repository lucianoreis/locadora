<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Frota\Dominio\CategoriaRepository;
use Locadora\Frota\Dominio\VeiculoRepository;
use Locadora\Locacao\Aplicacao\DTO\AdicionalEscolhidoDTO;
use Locadora\Locacao\Aplicacao\DTO\ReservaDTO;
use Locadora\Locacao\Dominio\AdicionalEscolhido;
use Locadora\Locacao\Dominio\AdicionalRepository;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\Ocupacao;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Clock\ClockInterface;

final readonly class ReservarLocacaoService
{
    public function __construct(
        private Transacao $transacao,
        private LocacaoRepository $locacoes,
        private AdicionalRepository $adicionais,
        private CategoriaRepository $categorias,
        private VeiculoRepository $veiculos,
        private ClienteRepository $clientes,
        private PoliticaDeCobranca $politica,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $clienteId, ReservaDTO $dados): Locacao
    {
        return $this->transacao->executar(function () use ($clienteId, $dados) {
            $agora = $this->relogio->now();
            $periodo = new Periodo($dados->retirada, $dados->devolucao);
            $this->clientes->obter($clienteId)->garantirAptoPara($periodo);

            // A trava vem antes da contagem: quem disputa a última vaga espera aqui.
            $categoria = $this->categorias->obterComTrava($dados->categoriaId);
            if (!$categoria->ativa()) {
                throw new RegraViolada('categoria_inativa', 'Esta categoria não está disponível para reserva.');
            }
            $ocupados = $this->locacoes->periodosOcupados($categoria->id(), $periodo, $agora);
            if (Ocupacao::pico($periodo, $ocupados) >= $this->veiculos->emOperacao($categoria->id())) {
                throw new RegraViolada('sem_disponibilidade', "Não há veículos da categoria {$categoria->nome()} para este período.");
            }

            $locacao = Locacao::reservar(
                $clienteId,
                $categoria->id(),
                $periodo,
                TarifaContratadaMapper::de($categoria->tarifa()),
                $this->escolher($dados->adicionais),
                $this->politica,
                $agora,
            );
            $this->locacoes->adicionar($locacao);

            return $locacao;
        });
    }

    /**
     * @param list<AdicionalEscolhidoDTO> $escolhas
     *
     * @return list<AdicionalEscolhido>
     */
    private function escolher(array $escolhas): array
    {
        $escolhidos = [];
        foreach ($escolhas as $escolha) {
            $adicional = $this->adicionais->porCodigo($escolha->codigo);
            if ($adicional === null || !$adicional->ativo()) {
                throw new RegraViolada('adicional_indisponivel', "O adicional \"{$escolha->codigo}\" não está disponível.");
            }
            if (isset($escolhidos[$adicional->id()])) {
                throw new RegraViolada('adicional_repetido', "O adicional \"{$escolha->codigo}\" aparece mais de uma vez; use a quantidade.");
            }
            $escolhidos[$adicional->id()] = new AdicionalEscolhido($adicional, $escolha->quantidade);
        }

        return array_values($escolhidos);
    }
}
