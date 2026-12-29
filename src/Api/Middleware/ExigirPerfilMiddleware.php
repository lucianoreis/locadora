<?php

declare(strict_types=1);

namespace Locadora\Api\Middleware;

use Mezzio\ProblemDetails\ProblemDetailsResponseFactory;
use Mezzio\Router\RouteResult;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** Compara o perfil do usuário com a opção "perfis" da rota, definida em config/routes.php. */
final readonly class ExigirPerfilMiddleware implements MiddlewareInterface
{
    public function __construct(private ProblemDetailsResponseFactory $problemas)
    {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $rota = $request->getAttribute(RouteResult::class)?->getMatchedRoute();
        if (!$rota || ($rota->getOptions()['publica'] ?? false)) {
            return $handler->handle($request);
        }
        // Rota sem perfis declarados é erro de configuração: falha fechada, em vez de liberar.
        $perfis = $rota->getOptions()['perfis'] ?? throw new \LogicException("A rota {$rota->getName()} não declara os perfis.");
        if (!in_array(UsuarioDaRequisicao::de($request)->perfil, $perfis, true)) {
            return $this->problemas->createResponse($request, 403, 'Seu perfil não permite esta operação.', additional: ['codigo' => 'sem_permissao']);
        }

        return $handler->handle($request);
    }
}
