<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Locacoes;

use Locadora\Api\Entrada\ReservaFiltro;
use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\ReservarLocacaoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** O cliente vem do token: ninguém reserva em nome de outra pessoa. */
final readonly class ReservarLocacaoHandler implements RequestHandlerInterface
{
    public function __construct(private ReservaFiltro $filtro, private ReservarLocacaoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(LocacaoSaida::de($this->service->executar(UsuarioDaRequisicao::clienteId($request), $this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
