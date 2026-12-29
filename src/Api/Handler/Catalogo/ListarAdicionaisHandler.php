<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Catalogo;

use Locadora\Api\Saida\AdicionalSaida;
use Locadora\Api\Saida\Json;
use Locadora\Locacao\Dominio\AdicionalRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarAdicionaisHandler implements RequestHandlerInterface
{
    public function __construct(private AdicionalRepository $adicionais)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(array_map(AdicionalSaida::de(...), $this->adicionais->todos(somenteAtivos: true)));
    }
}
