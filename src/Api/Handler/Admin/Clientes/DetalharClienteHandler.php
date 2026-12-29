<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Dominio\ClienteRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** O motivo do bloqueio é interno e só aparece aqui, para a equipe. */
final readonly class DetalharClienteHandler implements RequestHandlerInterface
{
    public function __construct(private ClienteRepository $clientes)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $cliente = $this->clientes->obter((string) $request->getAttribute('id'));

        return Json::criar([...ClienteSaida::de($cliente), 'motivoBloqueio' => $cliente->motivoBloqueio()]);
    }
}
