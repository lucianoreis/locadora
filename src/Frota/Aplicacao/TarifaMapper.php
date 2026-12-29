<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Frota\Aplicacao\DTO\CategoriaDTO;
use Locadora\Frota\Dominio\Tarifa;

final class TarifaMapper
{
    public static function de(CategoriaDTO $dados): Tarifa
    {
        return new Tarifa(
            Dinheiro::deCentavos($dados->diariaCentavos),
            Dinheiro::deCentavos($dados->caucaoCentavos),
            $dados->kmLivrePorDia,
            Dinheiro::deCentavos($dados->valorKmExcedenteCentavos),
        );
    }
}
