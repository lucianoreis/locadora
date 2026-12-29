<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Locacoes;

use Locadora\Api\Entrada\CancelamentoFiltro;
use Locadora\Api\Middleware\UsuarioDaRequisicao;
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
        $locacao = $this->service->executar((string) $request->getAttribute('id'), $dados['motivo'], UsuarioDaRequisicao::clienteId($request));

        return Json::criar(LocacaoSaida::de($locacao));
    }
}
