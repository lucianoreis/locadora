<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Aplicacao;

/** Quem está executando a operação. O middleware de autenticação preenche; o histórico de eventos lê. */
final class AutorAtual
{
    private ?string $email = null;

    public function definir(?string $email): void
    {
        $this->email = $email;
    }

    public function email(): ?string
    {
        return $this->email;
    }
}
