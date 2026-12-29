<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Aplicacao\DTO\UsuarioAutenticadoDTO;
use Locadora\Acesso\Dominio\NaoAutenticado;
use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Psr\Clock\ClockInterface;

final readonly class AutenticarTokenService
{
    public function __construct(
        private TokenDeAcessoRepository $tokens,
        private UsuarioRepository $usuarios,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(#[\SensitiveParameter] string $segredo): UsuarioAutenticadoDTO
    {
        $token = $this->tokens->porSegredo($segredo);
        if ($token === null || !$token->valido($this->relogio->now())) {
            throw new NaoAutenticado('token_invalido', 'Token inválido ou expirado.');
        }
        $usuario = $this->usuarios->obter($token->usuarioId());
        if (!$usuario->ativo()) {
            throw new NaoAutenticado('token_invalido', 'Token inválido ou expirado.');
        }

        return new UsuarioAutenticadoDTO($usuario->id(), $usuario->email(), $usuario->perfil(), $usuario->clienteId());
    }
}
