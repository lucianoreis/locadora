<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao\DTO;

final readonly class UsuarioDTO
{
    public function __construct(
        public string $nome,
        public string $email,
        #[\SensitiveParameter] public string $senha,
        public string $perfil,
    ) {
    }
}
