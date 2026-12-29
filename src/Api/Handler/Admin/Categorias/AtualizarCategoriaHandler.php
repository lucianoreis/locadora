<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Categorias;

use Locadora\Api\Entrada\CategoriaFiltro;
use Locadora\Api\Saida\CategoriaSaida;
use Locadora\Api\Saida\Json;
use Locadora\Frota\Aplicacao\AtualizarCategoriaService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class AtualizarCategoriaHandler implements RequestHandlerInterface
{
    public function __construct(private CategoriaFiltro $filtro, private AtualizarCategoriaService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(CategoriaSaida::de($this->service->executar((string) $request->getAttribute('id'), $this->filtro->paraDTO($request->getParsedBody()))));
    }
}
