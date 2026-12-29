<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Autenticacao;

use Laminas\Diactoros\Response\EmptyResponse;
use Locadora\Acesso\Aplicacao\RevogarTokenService;
use Locadora\Api\Middleware\AutenticacaoPorTokenMiddleware;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class RevogarTokenHandler implements RequestHandlerInterface
{
    public function __construct(private RevogarTokenService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $this->service->executar(AutenticacaoPorTokenMiddleware::segredo($request));

        return new EmptyResponse();
    }
}
