<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class AdicionalEscolhidoDTO
{
    public function __construct(public string $codigo, public int $quantidade = 1)
    {
    }
}
