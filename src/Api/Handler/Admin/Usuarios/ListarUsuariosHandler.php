<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Usuarios;

use Locadora\Acesso\Aplicacao\Consulta\ConsultaDeUsuarios;
use Locadora\Acesso\Dominio\Perfil;
use Locadora\Api\Entrada\Parametros;
use Locadora\Api\Saida\Json;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ListarUsuariosHandler implements RequestHandlerInterface
{
    public function __construct(private ConsultaDeUsuarios $consulta)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $parametros = new Parametros($request->getQueryParams());

        return Json::pagina($this->consulta->listar($parametros->paginacao(), perfil: $parametros->opcao('perfil', Perfil::class)));
    }
}
