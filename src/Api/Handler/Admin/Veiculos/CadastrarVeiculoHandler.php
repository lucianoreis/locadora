<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Veiculos;

use Locadora\Api\Entrada\VeiculoFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\VeiculoSaida;
use Locadora\Frota\Aplicacao\CadastrarVeiculoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CadastrarVeiculoHandler implements RequestHandlerInterface
{
    public function __construct(private VeiculoFiltro $filtro, private CadastrarVeiculoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(VeiculoSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
