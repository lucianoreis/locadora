<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Frota\Aplicacao\DTO\VeiculoDTO;
use Locadora\Frota\Dominio\CategoriaRepository;
use Locadora\Frota\Dominio\Placa;
use Locadora\Frota\Dominio\Veiculo;
use Locadora\Frota\Dominio\VeiculoRepository;

final readonly class CadastrarVeiculoService
{
    public function __construct(
        private Transacao $transacao,
        private VeiculoRepository $veiculos,
        private CategoriaRepository $categorias,
    ) {
    }

    public function executar(VeiculoDTO $dados): Veiculo
    {
        return $this->transacao->executar(function () use ($dados) {
            $placa = new Placa($dados->placa);
            if ($this->veiculos->porPlaca($placa) !== null) {
                throw new Conflito('placa_ja_cadastrada', "A placa {$placa->valor()} já está cadastrada.");
            }
            $categoria = $this->categorias->obter($dados->categoriaId);
            $veiculo = new Veiculo($placa, $dados->marca, $dados->modelo, $dados->ano, $dados->cor, $categoria->id(), $dados->quilometragem);
            $this->veiculos->adicionar($veiculo);

            return $veiculo;
        });
    }
}
