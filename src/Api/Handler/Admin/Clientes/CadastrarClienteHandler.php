<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Entrada\ClienteFiltro;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\CadastrarClienteService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CadastrarClienteHandler implements RequestHandlerInterface
{
    public function __construct(private ClienteFiltro $filtro, private CadastrarClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
