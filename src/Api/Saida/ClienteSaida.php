<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Clientes\Dominio\Cliente;

final class ClienteSaida
{
    /** @return array<string, mixed> */
    public static function de(Cliente $cliente): array
    {
        return [
            'id' => $cliente->id(),
            'nome' => $cliente->nome(),
            'cpf' => $cliente->cpf()->formatado(),
            'email' => $cliente->email(),
            'telefone' => $cliente->telefone(),
            'nascimento' => $cliente->nascimento()->format('Y-m-d'),
            'cnh' => [
                'numero' => $cliente->cnh()->numero(),
                'categoria' => $cliente->cnh()->categoria(),
                'validade' => $cliente->cnh()->validade()->format('Y-m-d'),
            ],
            'bloqueado' => $cliente->bloqueado(),
        ];
    }
}
