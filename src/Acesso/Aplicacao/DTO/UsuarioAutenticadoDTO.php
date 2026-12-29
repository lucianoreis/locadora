<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao\DTO;

use Locadora\Acesso\Dominio\Perfil;

final readonly class UsuarioAutenticadoDTO
{
    public function __construct(public string $id, public string $email, public Perfil $perfil, public ?string $clienteId)
    {
    }
}
