<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Frota\Aplicacao\DTO\VeiculoDTO;

final class VeiculoFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('placa', 8);
        $this->texto('marca', 40);
        $this->texto('modelo', 80);
        $this->inteiro('ano', 1950, 2100);
        $this->texto('cor', 30);
        $this->uuid('categoriaId');
        $this->inteiro('quilometragem', 0, 2_000_000);
    }

    public function paraDTO(mixed $corpo): VeiculoDTO
    {
        $d = $this->validar($corpo);

        return new VeiculoDTO($d['placa'], $d['marca'], $d['modelo'], $d['ano'], $d['cor'], $d['categoriaId'], $d['quilometragem']);
    }
}
