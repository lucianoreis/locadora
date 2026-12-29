<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Veiculos;

use Locadora\Api\Entrada\Parametros;
use Locadora\Api\Saida\Json;
use Locadora\Frota\Aplicacao\Consulta\ConsultaDeFrota;
use Locadora\Frota\Dominio\StatusVeiculo;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarVeiculosHandler implements RequestHandlerInterface
{
    public function __construct(private ConsultaDeFrota $consulta)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $parametros = new Parametros($request->getQueryParams());

        return Json::pagina($this->consulta->listar(
            $parametros->paginacao(),
            status: $parametros->opcao('status', StatusVeiculo::class),
            categoriaId: $parametros->uuid('categoriaId'),
            busca: $parametros->texto('busca'),
        ));
    }
}
