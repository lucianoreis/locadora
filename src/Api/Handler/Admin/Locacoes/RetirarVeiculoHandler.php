<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Entrada\RetiradaFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\RetirarVeiculoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class RetirarVeiculoHandler implements RequestHandlerInterface
{
    public function __construct(private RetiradaFiltro $filtro, private RetirarVeiculoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(LocacaoSaida::de($this->service->executar((string) $request->getAttribute('id'), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
