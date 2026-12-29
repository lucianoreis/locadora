<?php

declare(strict_types=1);

namespace Locadora\Api\Middleware;

use Locadora\Acesso\Aplicacao\DTO\UsuarioAutenticadoDTO;
use Psr\Http\Message\ServerRequestInterface;

/** Acesso ao usuário que o AutenticacaoPorTokenMiddleware colocou na requisição. */
final class UsuarioDaRequisicao
{
    public static function de(ServerRequestInterface $request): UsuarioAutenticadoDTO
    {
        return $request->getAttribute(UsuarioAutenticadoDTO::class)
            ?? throw new \LogicException('Rota sem autenticação tentou ler o usuário.');
    }

    public static function clienteId(ServerRequestInterface $request): string
    {
        return self::de($request)->clienteId
            ?? throw new \LogicException('Rota de cliente acessada por um usuário sem cliente.');
    }
}
