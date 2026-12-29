<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Aplicacao\DTO\TokenEmitidoDTO;
use Locadora\Acesso\Dominio\NaoAutenticado;
use Locadora\Acesso\Dominio\TokenDeAcesso;
use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Psr\Clock\ClockInterface;

final readonly class EmitirTokenService
{
    /** Hash de uma senha qualquer: iguala o tempo de resposta quando o e-mail não existe. */
    private const HASH_FICTICIO = '$2y$12$afF0/.cmM.oC1oDRBkAQ1eu3.xVs6R6ThmENfUZNqXA8QmXLNZZ3u';

    public function __construct(
        private Transacao $transacao,
        private UsuarioRepository $usuarios,
        private TokenDeAcessoRepository $tokens,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $email, #[\SensitiveParameter] string $senha): TokenEmitidoDTO
    {
        // A falha é devolvida como null, e não como exceção, para que a contagem dela seja gravada.
        $emitido = $this->transacao->executar(function () use ($email, $senha): ?TokenEmitidoDTO {
            $agora = $this->relogio->now();
            $usuario = $this->usuarios->porEmail($email);
            if ($usuario === null) {
                password_verify($senha, self::HASH_FICTICIO);

                return null;
            }
            $usuario = $this->usuarios->obterParaAlterar($usuario->id());
            if (!$usuario->conferirSenha($senha, $agora)) {
                return null;
            }

            $this->tokens->removerExpirados($agora);
            $segredo = TokenDeAcesso::gerarSegredo();
            $token = new TokenDeAcesso($segredo, $usuario->id(), $agora);
            $this->tokens->adicionar($token);

            return new TokenEmitidoDTO($segredo, $token->expiraEm(), $usuario->perfil()->value);
        });

        return $emitido ?? throw new NaoAutenticado('credenciais_invalidas', 'E-mail ou senha incorretos.');
    }
}
