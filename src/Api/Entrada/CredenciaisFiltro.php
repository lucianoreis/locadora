<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class CredenciaisFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->email('email');
        $this->texto('senha', 72);
    }
}
