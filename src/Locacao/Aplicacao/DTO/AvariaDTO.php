<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class AvariaDTO
{
    public function __construct(public string $descricao, public int $valorCentavos)
    {
    }
}
