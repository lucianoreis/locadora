<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Frota\Dominio\VeiculoRepository;
use Locadora\Locacao\Aplicacao\DTO\AvariaDTO;
use Locadora\Locacao\Aplicacao\DTO\DevolucaoDTO;
use Locadora\Locacao\Dominio\Avaria;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Clock\ClockInterface;

/** Altera Locacao e Veiculo na mesma transação: ou os dois mudam, ou nenhum. */
final readonly class DevolverVeiculoService
{
    public function __construct(
        private Transacao $transacao,
        private LocacaoRepository $locacoes,
        private VeiculoRepository $veiculos,
        private PoliticaDeCobranca $politica,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $locacaoId, DevolucaoDTO $dados): Locacao
    {
        return $this->transacao->executar(function () use ($locacaoId, $dados) {
            $locacao = $this->locacoes->obterParaAlterar($locacaoId);
            $avarias = array_map(
                static fn (AvariaDTO $avaria) => new Avaria($avaria->descricao, Dinheiro::deCentavos($avaria->valorCentavos)),
                $dados->avarias,
            );
            $locacao->devolver($dados->quilometragem, $dados->combustivel, $dados->observacoes, $avarias, $this->politica, $this->relogio->now());

            $veiculo = $this->veiculos->obterParaAlterar((string) $locacao->veiculoId());
            $veiculo->receber($dados->quilometragem, $dados->paraManutencao);

            return $locacao;
        });
    }
}
