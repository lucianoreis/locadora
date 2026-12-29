<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class RetiradaDTO
{
    public function __construct(
        public string $veiculoId,
        /** Oitavos de tanque, 0 a 8. */
        public int $combustivel,
        public string $observacoes = '',
    ) {
    }
}
