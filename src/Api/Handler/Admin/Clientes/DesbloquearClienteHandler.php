<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\DesbloquearClienteService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DesbloquearClienteHandler implements RequestHandlerInterface
{
    public function __construct(private DesbloquearClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->service->executar((string) $request->getAttribute('id'))));
    }
}
