<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Frota\Dominio\Tarifa;
use Locadora\Locacao\Dominio\TarifaContratada;

/** Fica na aplicação porque é a camada que pode enxergar Frota e Locação ao mesmo tempo. */
final class TarifaContratadaMapper
{
    public static function de(Tarifa $tarifa): TarifaContratada
    {
        return new TarifaContratada(
            $tarifa->diaria(),
            $tarifa->caucao(),
            $tarifa->kmLivrePorDia(),
            $tarifa->valorKmExcedente(),
        );
    }
}
