<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Usuarios;

use Laminas\Diactoros\Response\EmptyResponse;
use Locadora\Acesso\Aplicacao\DesativarUsuarioService;
use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DesativarUsuarioHandler implements RequestHandlerInterface
{
    public function __construct(private DesativarUsuarioService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $this->service->executar((string) $request->getAttribute('id'), UsuarioDaRequisicao::de($request)->id);

        return new EmptyResponse();
    }
}
