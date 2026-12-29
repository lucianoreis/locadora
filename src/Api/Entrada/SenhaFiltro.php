<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class SenhaFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('senhaAtual', 72);
        $this->texto('novaSenha', 72);
    }
}
