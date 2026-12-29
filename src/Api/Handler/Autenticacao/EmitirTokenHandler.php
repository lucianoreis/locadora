<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Autenticacao;

use Locadora\Acesso\Aplicacao\EmitirTokenService;
use Locadora\Api\Entrada\CredenciaisFiltro;
use Locadora\Api\Saida\Json;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class EmitirTokenHandler implements RequestHandlerInterface
{
    public function __construct(private CredenciaisFiltro $filtro, private EmitirTokenService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $dados = $this->filtro->validar($request->getParsedBody());
        $token = $this->service->executar($dados['email'], $dados['senha']);

        return Json::criar([
            'token' => $token->segredo,
            'tipo' => 'Bearer',
            'expiraEm' => Json::dataHora($token->expiraEm),
            'perfil' => $token->perfil,
        ], 201);
    }
}
