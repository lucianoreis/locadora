<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class PagamentoDTO
{
    public function __construct(public string $forma, public int $valorCentavos)
    {
    }
}
