<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class CancelamentoFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('motivo', 255);
    }
}
