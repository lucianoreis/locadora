<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Conta;

use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Dominio\ClienteRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DetalharContaHandler implements RequestHandlerInterface
{
    public function __construct(private ClienteRepository $clientes)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(ClienteSaida::de($this->clientes->obter(UsuarioDaRequisicao::clienteId($request))));
    }
}
