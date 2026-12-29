<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Entrada\BloqueioFiltro;
use Locadora\Api\Saida\ClienteSaida;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\BloquearClienteService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class BloquearClienteHandler implements RequestHandlerInterface
{
    public function __construct(private BloqueioFiltro $filtro, private BloquearClienteService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $this->filtro->validar($request->getParsedBody());

        return Json::criar(ClienteSaida::de($this->service->executar((string) $request->getAttribute('id'), $dados['motivo'])));
    }
}
