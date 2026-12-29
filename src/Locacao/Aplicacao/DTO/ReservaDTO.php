<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

final readonly class ReservaDTO
{
    /** @param list<AdicionalEscolhidoDTO> $adicionais */
    public function __construct(
        public string $categoriaId,
        public \DateTimeImmutable $retirada,
        public \DateTimeImmutable $devolucao,
        public array $adicionais = [],
    ) {
    }
}
