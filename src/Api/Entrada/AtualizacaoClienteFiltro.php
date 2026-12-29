<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Clientes\Aplicacao\DTO\AtualizacaoClienteDTO;

final class AtualizacaoClienteFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('nome', 120);
        $this->texto('telefone', 20);
        $this->texto('cnhNumero', 11);
        $this->texto('cnhCategoria', 2);
        $this->data('cnhValidade');
    }

    public function paraDTO(mixed $corpo): AtualizacaoClienteDTO
    {
        $d = $this->validar($corpo);

        return new AtualizacaoClienteDTO($d['nome'], $d['telefone'], $d['cnhNumero'], $d['cnhCategoria'], new \DateTimeImmutable($d['cnhValidade']));
    }
}
