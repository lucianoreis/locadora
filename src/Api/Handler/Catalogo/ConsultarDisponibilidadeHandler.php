<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Catalogo;

use Locadora\Api\Entrada\DisponibilidadeFiltro;
use Locadora\Api\Entrada\Filtro;
use Locadora\Api\Saida\DisponibilidadeSaida;
use Locadora\Api\Saida\Json;
use Locadora\Locacao\Aplicacao\ConsultarDisponibilidadeService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ConsultarDisponibilidadeHandler implements RequestHandlerInterface
{
    public function __construct(private DisponibilidadeFiltro $filtro, private ConsultarDisponibilidadeService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $this->filtro->validar($request->getQueryParams());
        $opcoes = $this->service->executar(Filtro::dataHora($dados['retirada']), Filtro::dataHora($dados['devolucao']));

        return Json::criar(array_map(DisponibilidadeSaida::de(...), $opcoes));
    }
}
