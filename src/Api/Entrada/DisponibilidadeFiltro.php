<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

/** Valida a query string de GET /v1/disponibilidade. */
final class DisponibilidadeFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->instante('retirada');
        $this->instante('devolucao');
    }
}
