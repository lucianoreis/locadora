<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Entrada\DevolucaoFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\DevolverVeiculoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DevolverVeiculoHandler implements RequestHandlerInterface
{
    public function __construct(private DevolucaoFiltro $filtro, private DevolverVeiculoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(LocacaoSaida::de($this->service->executar((string) $request->getAttribute('id'), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
