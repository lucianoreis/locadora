<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Conta;

use Locadora\Api\Entrada\AtualizacaoClienteFiltro;
use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\AtualizarClienteService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class AtualizarContaHandler implements RequestHandlerInterface
{
    public function __construct(private AtualizacaoClienteFiltro $filtro, private AtualizarClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->service->executar(UsuarioDaRequisicao::clienteId($request), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
