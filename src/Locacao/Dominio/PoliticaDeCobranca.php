<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\Periodo;

/**
 * Serviço de domínio: todas as contas da locadora em um só lugar.
 * Os números vêm de config/autoload/cobranca.global.php.
 */
final readonly class PoliticaDeCobranca
{
    public function __construct(
        public int $toleranciaMinutos,
        public int $acrescimoAtrasoPercentual,
        public int $oitavoDeTanqueCentavos,
        public int $cancelamentoGratisHoras,
    ) {
    }

    /**
     * @param list<AdicionalEscolhido> $adicionais
     *
     * @return list<Cobranca>
     */
    public function daReserva(Periodo $periodo, TarifaContratada $tarifa, array $adicionais): array
    {
        $diarias = $periodo->diarias($this->toleranciaMinutos);
        $linhas = [new Cobranca(TipoItem::Diaria, 'Diárias', $diarias, $tarifa->diaria())];

        foreach ($adicionais as $escolhido) {
            $nome = $escolhido->adicional->nome();
            $linhas[] = new Cobranca(
                TipoItem::Adicional,
                $escolhido->quantidade > 1 ? "$nome ({$escolhido->quantidade} por dia)" : $nome,
                $diarias * $escolhido->quantidade,
                $escolhido->adicional->valorDiaria(),
            );
        }

        return $linhas;
    }

    /**
     * O que se soma à fatura na devolução. Devolver antes não reduz as diárias contratadas.
     *
     * @param list<Avaria> $avarias
     *
     * @return list<Cobranca>
     */
    public function daDevolucao(Periodo $periodo, TarifaContratada $tarifa, Vistoria $saida, Vistoria $volta, array $avarias): array
    {
        $linhas = [];

        $atraso = $periodo->diariasDeAtraso($volta->realizadaEm(), $this->toleranciaMinutos);
        if ($atraso > 0) {
            $linhas[] = new Cobranca(
                TipoItem::Atraso,
                "Diárias por atraso (+{$this->acrescimoAtrasoPercentual}%)",
                $atraso,
                $tarifa->diaria()->comAcrescimo($this->acrescimoAtrasoPercentual),
            );
        }

        if ($tarifa->kmLivrePorDia() !== null) {
            $franquia = $tarifa->kmLivrePorDia() * ($periodo->diarias($this->toleranciaMinutos) + $atraso);
            $excedente = $volta->quilometragem() - $saida->quilometragem() - $franquia;
            if ($excedente > 0) {
                $linhas[] = new Cobranca(TipoItem::KmExcedente, "Km excedente (franquia de $franquia km)", $excedente, $tarifa->valorKmExcedente());
            }
        }

        $faltando = $saida->combustivel() - $volta->combustivel();
        if ($faltando > 0) {
            $linhas[] = new Cobranca(TipoItem::Combustivel, 'Combustível (oitavos de tanque)', $faltando, Dinheiro::deCentavos($this->oitavoDeTanqueCentavos));
        }

        foreach ($avarias as $avaria) {
            $linhas[] = new Cobranca(TipoItem::Avaria, 'Avaria: '.$avaria->descricao, 1, $avaria->valor);
        }

        return $linhas;
    }

    /** @return list<Cobranca> */
    public function doCancelamento(Periodo $periodo, TarifaContratada $tarifa, \DateTimeImmutable $agora): array
    {
        $limite = $periodo->inicio()->modify("-{$this->cancelamentoGratisHoras} hours");

        return $agora <= $limite
            ? []
            : [new Cobranca(TipoItem::Multa, "Cancelamento a menos de {$this->cancelamentoGratisHoras}h da retirada", 1, $tarifa->diaria())];
    }

    /** @return list<Cobranca> */
    public function doNaoComparecimento(TarifaContratada $tarifa): array
    {
        return [new Cobranca(TipoItem::Multa, 'Não comparecimento', 1, $tarifa->diaria())];
    }
}
