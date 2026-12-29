<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

final class ReservaDeBalcaoFiltro extends ReservaFiltro
{
    protected function campos(): void
    {
        $this->uuid('clienteId');
        parent::campos();
    }
}
