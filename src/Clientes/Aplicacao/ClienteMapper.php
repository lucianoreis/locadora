<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao;

use Locadora\Clientes\Aplicacao\DTO\ClienteDTO;
use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\Cnh;
use Locadora\Clientes\Dominio\Cpf;

final class ClienteMapper
{
    public static function de(ClienteDTO $dados, \DateTimeImmutable $agora): Cliente
    {
        return new Cliente(
            $dados->nome,
            new Cpf($dados->cpf),
            $dados->email,
            $dados->telefone,
            $dados->nascimento,
            new Cnh($dados->cnhNumero, $dados->cnhCategoria, $dados->cnhValidade),
            $agora,
        );
    }
}
