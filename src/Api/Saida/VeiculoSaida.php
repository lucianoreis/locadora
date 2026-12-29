<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Frota\Dominio\Veiculo;

final class VeiculoSaida
{
    /** @return array<string, mixed> */
    public static function de(Veiculo $veiculo): array
    {
        return [
            'id' => $veiculo->id(),
            'placa' => $veiculo->placa()->valor(),
            'marca' => $veiculo->marca(),
            'modelo' => $veiculo->modelo(),
            'ano' => $veiculo->ano(),
            'cor' => $veiculo->cor(),
            'categoriaId' => $veiculo->categoriaId(),
            'quilometragem' => $veiculo->quilometragem(),
            'status' => $veiculo->status()->value,
        ];
    }
}
