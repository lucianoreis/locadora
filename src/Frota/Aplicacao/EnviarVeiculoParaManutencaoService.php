<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Frota\Dominio\Veiculo;
use Locadora\Frota\Dominio\VeiculoRepository;

final readonly class EnviarVeiculoParaManutencaoService
{
    public function __construct(private Transacao $transacao, private VeiculoRepository $veiculos)
    {
    }

    public function executar(string $id): Veiculo
    {
        return $this->transacao->executar(function () use ($id) {
            $veiculo = $this->veiculos->obterParaAlterar($id);
            $veiculo->enviarParaManutencao();

            return $veiculo;
        });
    }
}
