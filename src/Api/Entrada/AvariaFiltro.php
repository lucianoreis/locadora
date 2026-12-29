<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class AvariaFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('descricao', 200);
        $this->inteiro('valorCentavos', 1, self::CENTAVOS_MAXIMO);
    }
}
