<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Categorias;

use Locadora\Api\Entrada\CategoriaFiltro;
use Locadora\Api\Saida\CategoriaSaida;
use Locadora\Api\Saida\Json;
use Locadora\Frota\Aplicacao\CadastrarCategoriaService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CadastrarCategoriaHandler implements RequestHandlerInterface
{
    public function __construct(private CategoriaFiltro $filtro, private CadastrarCategoriaService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(CategoriaSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
