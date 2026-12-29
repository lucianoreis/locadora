<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Locacao\Aplicacao\DTO\PagamentoDTO;
use Locadora\Locacao\Dominio\FormaDePagamento;

/** Usado para pagamentos e reembolsos. */
final class PagamentoFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->opcao('forma', FormaDePagamento::class);
        $this->inteiro('valorCentavos', 1, self::CENTAVOS_MAXIMO);
    }

    public function paraDTO(mixed $corpo): PagamentoDTO
    {
        $d = $this->validar($corpo);

        return new PagamentoDTO($d['forma'], $d['valorCentavos']);
    }
}
