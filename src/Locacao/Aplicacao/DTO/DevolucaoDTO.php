<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class DevolucaoDTO
{
    /** @param list<AvariaDTO> $avarias */
    public function __construct(
        public int $quilometragem,
        /** Oitavos de tanque, 0 a 8. */
        public int $combustivel,
        public string $observacoes = '',
        public array $avarias = [],
        public bool $paraManutencao = false,
    ) {
    }
}
