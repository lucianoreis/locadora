<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Locacao\Aplicacao\DTO\AdicionalEscolhidoDTO;
use Locadora\Locacao\Aplicacao\DTO\ReservaDTO;

class ReservaFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->uuid('categoriaId');
        $this->instante('retirada');
        $this->instante('devolucao');
        $this->lista('adicionais', new AdicionalEscolhidoFiltro(), 20);
    }

    public function paraDTO(mixed $corpo): ReservaDTO
    {
        $d = $this->validar($corpo);

        return new ReservaDTO(
            $d['categoriaId'],
            self::dataHora($d['retirada']),
            self::dataHora($d['devolucao']),
            array_map(static fn (array $a) => new AdicionalEscolhidoDTO($a['codigo'], $a['quantidade'] ?? 1), $d['adicionais']),
        );
    }
}
