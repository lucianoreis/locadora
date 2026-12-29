<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Acesso\Dominio\Usuario;

final class UsuarioSaida
{
    /** @return array<string, mixed> */
    public static function de(Usuario $usuario): array
    {
        return [
            'id' => $usuario->id(),
            'nome' => $usuario->nome(),
            'email' => $usuario->email(),
            'perfil' => $usuario->perfil()->value,
            'ativo' => $usuario->ativo(),
        ];
    }
}
