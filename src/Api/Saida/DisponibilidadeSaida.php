<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Locacao\Aplicacao\DTO\DisponibilidadeDTO;

final class DisponibilidadeSaida
{
    /** @return array<string, mixed> */
    public static function de(DisponibilidadeDTO $opcao): array
    {
        return [
            'categoria' => CategoriaSaida::de($opcao->categoria),
            'disponivel' => $opcao->livres > 0,
            'livres' => $opcao->livres,
            'diarias' => $opcao->diarias,
            'totalCentavos' => $opcao->total->centavos(),
        ];
    }
}
