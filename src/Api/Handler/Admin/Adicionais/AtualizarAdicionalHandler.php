<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Adicionais;

use Locadora\Api\Entrada\AdicionalFiltro;
use Locadora\Api\Saida\AdicionalSaida;
use Locadora\Api\Saida\Json;
use Locadora\Locacao\Aplicacao\AtualizarAdicionalService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class AtualizarAdicionalHandler implements RequestHandlerInterface
{
    public function __construct(private AdicionalFiltro $filtro, private AtualizarAdicionalService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(AdicionalSaida::de($this->service->executar((string) $request->getAttribute('id'), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
