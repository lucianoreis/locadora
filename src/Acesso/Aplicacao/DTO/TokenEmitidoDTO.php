<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao\DTO;

/** O segredo aparece só aqui, na resposta do login; depois só existe o hash. */
final readonly class TokenEmitidoDTO
{
    public function __construct(public string $segredo, public \DateTimeImmutable $expiraEm, public string $perfil)
    {
    }
}
