<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Entrada\CancelamentoFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\CancelarLocacaoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CancelarLocacaoHandler implements RequestHandlerInterface
{
    public function __construct(private CancelamentoFiltro $filtro, private CancelarLocacaoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $this->filtro->validar($request->getParsedBody());

        return Json::criar(LocacaoSaida::de($this->service->executar((string) $request->getAttribute('id'), $dados['motivo'])));
    }
}
