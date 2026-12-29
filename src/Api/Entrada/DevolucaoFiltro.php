<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Locacao\Aplicacao\DTO\AvariaDTO;
use Locadora\Locacao\Aplicacao\DTO\DevolucaoDTO;

final class DevolucaoFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->inteiro('quilometragem', 0, 2_000_000);
        $this->inteiro('combustivel', 0, 8);
        $this->texto('observacoes', 2000, obrigatorio: false);
        $this->lista('avarias', new AvariaFiltro(), 50);
        $this->booleano('paraManutencao');
    }

    public function paraDTO(mixed $corpo): DevolucaoDTO
    {
        $d = $this->validar($corpo);

        return new DevolucaoDTO(
            $d['quilometragem'],
            $d['combustivel'],
            $d['observacoes'] ?? '',
            array_map(static fn (array $a) => new AvariaDTO($a['descricao'], $a['valorCentavos']), $d['avarias']),
            $d['paraManutencao'] ?? false,
        );
    }
}
