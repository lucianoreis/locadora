<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Acesso\Aplicacao\DTO\ContaDeClienteDTO;

final class ContaFiltro extends Filtro
{
    public function __construct(private readonly ClienteFiltro $cliente)
    {
        parent::__construct();
    }

    protected function campos(): void
    {
        $this->texto('senha', 72);
    }

    public function paraDTO(mixed $corpo): ContaDeClienteDTO
    {
        return new ContaDeClienteDTO($this->cliente->paraDTO($corpo), $this->validar($corpo)['senha']);
    }
}
