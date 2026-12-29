<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Entrada\AtualizacaoClienteFiltro;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\AtualizarClienteService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class AtualizarClienteHandler implements RequestHandlerInterface
{
    public function __construct(private AtualizacaoClienteFiltro $filtro, private AtualizarClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->service->executar((string) $request->getAttribute('id'), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
