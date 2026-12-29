<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Locacao\Aplicacao\DTO\AdicionalDTO;

final class AdicionalFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('codigo', 30);
        $this->texto('nome', 80);
        $this->inteiro('valorDiariaCentavos', 0, self::CENTAVOS_MAXIMO);
        $this->booleano('ativo');
    }

    public function paraDTO(mixed $corpo): AdicionalDTO
    {
        $d = $this->validar($corpo);

        return new AdicionalDTO($d['codigo'], $d['nome'], $d['valorDiariaCentavos'], $d['ativo'] ?? true);
    }
}
