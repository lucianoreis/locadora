<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Clientes;

use Locadora\Api\Entrada\Parametros;
use Locadora\Api\Saida\Json;
use Locadora\Clientes\Aplicacao\Consulta\ConsultaDeClientes;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarClientesHandler implements RequestHandlerInterface
{
    public function __construct(private ConsultaDeClientes $consulta)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $parametros = new Parametros($request->getQueryParams());

        return Json::pagina($this->consulta->listar($parametros->paginacao(), busca: $parametros->texto('busca')));
    }
}
