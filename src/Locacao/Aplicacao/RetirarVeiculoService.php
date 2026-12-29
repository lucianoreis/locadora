<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Frota\Dominio\VeiculoRepository;
use Locadora\Locacao\Aplicacao\DTO\RetiradaDTO;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Psr\Clock\ClockInterface;

/** Altera Locacao e Veiculo na mesma transação: ou os dois mudam, ou nenhum. */
final readonly class RetirarVeiculoService
{
    public function __construct(
        private Transacao $transacao,
        private LocacaoRepository $locacoes,
        private VeiculoRepository $veiculos,
        private ClienteRepository $clientes,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $locacaoId, RetiradaDTO $dados): Locacao
    {
        return $this->transacao->executar(function () use ($locacaoId, $dados) {
            $locacao = $this->locacoes->obterParaAlterar($locacaoId);
            // A situação do cliente pode ter mudado desde a reserva.
            $this->clientes->obter($locacao->clienteId())->garantirAptoPara($locacao->periodo());

            $veiculo = $this->veiculos->obterParaAlterar($dados->veiculoId);
            if ($veiculo->categoriaId() !== $locacao->categoriaId()) {
                throw new RegraViolada('categoria_diferente', 'O veículo escolhido não é da categoria reservada.');
            }

            $locacao->retirar($veiculo->id(), $veiculo->placa()->valor(), $veiculo->quilometragem(), $dados->combustivel, $dados->observacoes, $this->relogio->now());
            $veiculo->entregar();

            return $locacao;
        });
    }
}
