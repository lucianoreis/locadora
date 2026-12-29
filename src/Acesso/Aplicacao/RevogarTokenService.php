<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;

final readonly class RevogarTokenService
{
    public function __construct(private Transacao $transacao, private TokenDeAcessoRepository $tokens)
    {
    }

    public function executar(#[\SensitiveParameter] string $segredo): void
    {
        $this->transacao->executar(function () use ($segredo): void {
            $token = $this->tokens->porSegredo($segredo);
            if ($token !== null) {
                $this->tokens->remover($token);
            }
        });
    }
}
