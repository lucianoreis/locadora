<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class AdicionalDTO
{
    public function __construct(
        public string $codigo,
        public string $nome,
        public int $valorDiariaCentavos,
        public bool $ativo = true,
    ) {
    }
}
