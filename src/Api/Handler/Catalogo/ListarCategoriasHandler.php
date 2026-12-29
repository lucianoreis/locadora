<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Catalogo;

use Locadora\Api\Saida\CategoriaSaida;
use Locadora\Api\Saida\Json;
use Locadora\Frota\Dominio\CategoriaRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarCategoriasHandler implements RequestHandlerInterface
{
    public function __construct(private CategoriaRepository $categorias)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(array_map(CategoriaSaida::de(...), $this->categorias->todas(somenteAtivas: true)));
    }
}
