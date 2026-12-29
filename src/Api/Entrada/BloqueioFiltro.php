<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class BloqueioFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('motivo', 255);
    }
}
