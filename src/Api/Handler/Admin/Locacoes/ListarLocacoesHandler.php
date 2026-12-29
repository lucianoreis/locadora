<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Entrada\Parametros;
use Locadora\Api\Saida\Json;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDeLocacoes;
use Locadora\Locacao\Dominio\StatusLocacao;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarLocacoesHandler implements RequestHandlerInterface
{
    public function __construct(private ConsultaDeLocacoes $consulta)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $parametros = new Parametros($request->getQueryParams());

        return Json::pagina($this->consulta->listar(
            $parametros->paginacao(),
            status: $parametros->opcao('status', StatusLocacao::class),
            clienteId: $parametros->uuid('clienteId'),
            busca: $parametros->texto('busca'),
        ));
    }
}
