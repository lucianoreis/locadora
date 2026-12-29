<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Conta;

use Locadora\Acesso\Aplicacao\CriarContaDeClienteService;
use Locadora\Api\Entrada\ContaFiltro;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CriarContaHandler implements RequestHandlerInterface
{
    public function __construct(private ContaFiltro $filtro, private CriarContaDeClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
