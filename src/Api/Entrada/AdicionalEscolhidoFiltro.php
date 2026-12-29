<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class AdicionalEscolhidoFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('codigo', 30);
        $this->inteiro('quantidade', 1, 10, obrigatorio: false);
    }
}
