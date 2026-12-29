<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Conta;

use Laminas\Diactoros\Response\EmptyResponse;
use Locadora\Acesso\Aplicacao\AlterarSenhaService;
use Locadora\Api\Entrada\SenhaFiltro;
use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class AlterarSenhaHandler implements RequestHandlerInterface
{
    public function __construct(private SenhaFiltro $filtro, private AlterarSenhaService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $this->filtro->validar($request->getParsedBody());
        $this->service->executar(UsuarioDaRequisicao::de($request)->id, $dados['senhaAtual'], $dados['novaSenha']);

        return new EmptyResponse();
    }
}
