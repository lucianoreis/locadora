<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Veiculos;

use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\VeiculoSaida;
use Locadora\Frota\Aplicacao\LiberarVeiculoDaManutencaoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class LiberarVeiculoDaManutencaoHandler implements RequestHandlerInterface
{
    public function __construct(private LiberarVeiculoDaManutencaoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(VeiculoSaida::de($this->service->executar((string) $request->getAttribute('id'))));
    }
}
