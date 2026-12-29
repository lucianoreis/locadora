<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\RegraViolada;

final readonly class DesativarUsuarioService
{
    public function __construct(
        private Transacao $transacao,
        private UsuarioRepository $usuarios,
        private TokenDeAcessoRepository $tokens,
    ) {
    }

    public function executar(string $id, string $solicitanteId): void
    {
        if ($id === $solicitanteId) {
            throw new RegraViolada('proprio_usuario', 'Você não pode desativar o próprio acesso.');
        }
        $this->transacao->executar(function () use ($id): void {
            $this->usuarios->obterParaAlterar($id)->desativar();
            $this->tokens->removerDoUsuario($id);
        });
    }
}
