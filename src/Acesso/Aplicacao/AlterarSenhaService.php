<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Psr\Clock\ClockInterface;

/** Trocar a senha encerra todas as sessões do usuário, inclusive a atual. */
final readonly class AlterarSenhaService
{
    public function __construct(
        private Transacao $transacao,
        private UsuarioRepository $usuarios,
        private TokenDeAcessoRepository $tokens,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $usuarioId, #[\SensitiveParameter] string $atual, #[\SensitiveParameter] string $nova): void
    {
        $trocou = $this->transacao->executar(function () use ($usuarioId, $atual, $nova): bool {
            $usuario = $this->usuarios->obterParaAlterar($usuarioId);
            if (!$usuario->trocarSenha($atual, $nova, $this->relogio->now())) {
                return false;
            }
            $this->tokens->removerDoUsuario($usuarioId);

            return true;
        });

        if (!$trocou) {
            throw new RegraViolada('senha_atual_incorreta', 'A senha atual não confere.');
        }
    }
}
