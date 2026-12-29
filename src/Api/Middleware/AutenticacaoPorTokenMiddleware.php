<?php

declare(strict_types=1);

namespace Locadora\Api\Middleware;

use Locadora\Acesso\Aplicacao\AutenticarTokenService;
use Locadora\Acesso\Aplicacao\DTO\UsuarioAutenticadoDTO;
use Locadora\Acesso\Dominio\NaoAutenticado;
use Locadora\Compartilhado\Aplicacao\AutorAtual;
use Mezzio\Router\RouteResult;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** Toda rota exige token, exceto as marcadas com a opção "publica" em config/routes.php. */
final readonly class AutenticacaoPorTokenMiddleware implements MiddlewareInterface
{
    public function __construct(private AutenticarTokenService $autenticar, private AutorAtual $autor)
    {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $this->autor->definir(null);
        $rota = $request->getAttribute(RouteResult::class)?->getMatchedRoute();
        if (!$rota || ($rota->getOptions()['publica'] ?? false)) {
            return $handler->handle($request); // sem rota, o pipeline responde 404 adiante
        }

        $usuario = $this->autenticar->executar(self::segredo($request));
        $this->autor->definir($usuario->email);

        return $handler->handle($request->withAttribute(UsuarioAutenticadoDTO::class, $usuario));
    }

    public static function segredo(ServerRequestInterface $request): string
    {
        if (preg_match('/^Bearer ([a-f0-9]{64})$/iD', $request->getHeaderLine('Authorization'), $partes) !== 1) {
            throw new NaoAutenticado('token_ausente', 'Envie o token no cabeçalho Authorization: Bearer.');
        }

        return $partes[1];
    }
}
