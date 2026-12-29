<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Clientes\Aplicacao\DTO\ClienteDTO;

class ClienteFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('nome', 120);
        $this->texto('cpf', 14);
        $this->email('email');
        $this->texto('telefone', 20);
        $this->data('nascimento');
        $this->texto('cnhNumero', 11);
        $this->texto('cnhCategoria', 2);
        $this->data('cnhValidade');
    }

    public function paraDTO(mixed $corpo): ClienteDTO
    {
        $d = $this->validar($corpo);

        return new ClienteDTO(
            $d['nome'],
            $d['cpf'],
            $d['email'],
            $d['telefone'],
            new \DateTimeImmutable($d['nascimento']),
            $d['cnhNumero'],
            $d['cnhCategoria'],
            new \DateTimeImmutable($d['cnhValidade']),
        );
    }
}
