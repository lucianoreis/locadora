<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao\DTO;

final readonly class VeiculoDTO
{
    public function __construct(
        public string $placa,
        public string $marca,
        public string $modelo,
        public int $ano,
        public string $cor,
        public string $categoriaId,
        public int $quilometragem,
    ) {
    }
}
