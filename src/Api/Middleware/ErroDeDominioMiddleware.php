<?php

declare(strict_types=1);

namespace Locadora\Api\Middleware;

use Locadora\Acesso\Dominio\MuitasTentativas;
use Locadora\Acesso\Dominio\NaoAutenticado;
use Locadora\Api\Entrada\EntradaInvalida;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Compartilhado\Dominio\ErroDeDominio;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Mezzio\ProblemDetails\ProblemDetailsResponseFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** Traduz os erros conhecidos para HTTP (RFC 7807). O domínio não sabe o que é um status. */
final readonly class ErroDeDominioMiddleware implements MiddlewareInterface
{
    public function __construct(private ProblemDetailsResponseFactory $problemas)
    {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        try {
            return $handler->handle($request);
        } catch (EntradaInvalida $e) {
            return $this->problemas->createResponse($request, 422, $e->getMessage(), additional: ['codigo' => 'entrada_invalida', 'campos' => $e->campos]);
        } catch (ErroDeDominio $e) {
            $status = match (true) {
                $e instanceof NaoAutenticado => 401,
                $e instanceof NaoEncontrado => 404,
                $e instanceof Conflito => 409,
                $e instanceof MuitasTentativas => 429,
                default => 422,
            };
            $resposta = $this->problemas->createResponse($request, $status, $e->getMessage(), additional: ['codigo' => $e->codigo]);

            return $status === 401 ? $resposta->withHeader('WWW-Authenticate', 'Bearer') : $resposta;
        }
    }
}
