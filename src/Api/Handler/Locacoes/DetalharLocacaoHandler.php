<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Locacoes;

use Locadora\Api\Middleware\UsuarioDaRequisicao;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DetalharLocacaoHandler implements RequestHandlerInterface
{
    public function __construct(private LocacaoRepository $locacoes)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $locacao = $this->locacoes->obter((string) $request->getAttribute('id'));
        if (!$locacao->pertenceA(UsuarioDaRequisicao::clienteId($request))) {
            // 404 em vez de 403: não confirma que a locação de outra pessoa existe.
            throw new NaoEncontrado('locacao_nao_encontrada', 'Locação não encontrada.');
        }

        return Json::criar(LocacaoSaida::de($locacao));
    }
}
