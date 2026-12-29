<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Locacao\Dominio\Adicional;

final class AdicionalSaida
{
    /** @return array<string, mixed> */
    public static function de(Adicional $adicional): array
    {
        return [
            'id' => $adicional->id(),
            'codigo' => $adicional->codigo(),
            'nome' => $adicional->nome(),
            'valorDiariaCentavos' => $adicional->valorDiaria()->centavos(),
            'ativo' => $adicional->ativo(),
        ];
    }
}
