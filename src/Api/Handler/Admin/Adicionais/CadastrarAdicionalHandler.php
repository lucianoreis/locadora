<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Adicionais;

use Locadora\Api\Entrada\AdicionalFiltro;
use Locadora\Api\Saida\AdicionalSaida;
use Locadora\Api\Saida\Json;
use Locadora\Locacao\Aplicacao\CadastrarAdicionalService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CadastrarAdicionalHandler implements RequestHandlerInterface
{
    public function __construct(private AdicionalFiltro $filtro, private CadastrarAdicionalService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(AdicionalSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
