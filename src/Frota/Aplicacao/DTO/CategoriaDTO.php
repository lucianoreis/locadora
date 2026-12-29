<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao\DTO;

final readonly class CategoriaDTO
{
    public function __construct(
        public string $codigo,
        public string $nome,
        public string $descricao,
        public int $diariaCentavos,
        public int $caucaoCentavos,
        /** null = quilometragem livre */
        public ?int $kmLivrePorDia,
        public int $valorKmExcedenteCentavos,
        public bool $ativa = true,
    ) {
    }
}
