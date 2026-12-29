<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Frota\Aplicacao\DTO\CategoriaDTO;

final class CategoriaFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('codigo', 10);
        $this->texto('nome', 80);
        $this->texto('descricao', 255, obrigatorio: false);
        $this->inteiro('diariaCentavos', 1, self::CENTAVOS_MAXIMO);
        $this->inteiro('caucaoCentavos', 0, self::CENTAVOS_MAXIMO);
        $this->inteiro('kmLivrePorDia', 0, 10_000, obrigatorio: false);
        $this->inteiro('valorKmExcedenteCentavos', 0, 100_000);
        $this->booleano('ativa');
    }

    public function paraDTO(mixed $corpo): CategoriaDTO
    {
        $d = $this->validar($corpo);

        return new CategoriaDTO(
            $d['codigo'],
            $d['nome'],
            $d['descricao'] ?? '',
            $d['diariaCentavos'],
            $d['caucaoCentavos'],
            $d['kmLivrePorDia'],
            $d['valorKmExcedenteCentavos'],
            $d['ativa'] ?? true,
        );
    }
}
