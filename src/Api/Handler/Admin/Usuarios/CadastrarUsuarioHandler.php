<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Usuarios;

use Locadora\Acesso\Aplicacao\CadastrarUsuarioService;
use Locadora\Api\Entrada\UsuarioFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\UsuarioSaida;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class CadastrarUsuarioHandler implements RequestHandlerInterface
{
    public function __construct(private UsuarioFiltro $filtro, private CadastrarUsuarioService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar(UsuarioSaida::de($this->service->executar($this->filtro->paraDTO($request->getParsedBody()))), 201);
    }
}
