<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Locacao\Aplicacao\DTO\RetiradaDTO;

final class RetiradaFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->uuid('veiculoId');
        $this->inteiro('combustivel', 0, 8);
        $this->texto('observacoes', 2000, obrigatorio: false);
    }

    public function paraDTO(mixed $corpo): RetiradaDTO
    {
        $d = $this->validar($corpo);

        return new RetiradaDTO($d['veiculoId'], $d['combustivel'], $d['observacoes'] ?? '');
    }
}
