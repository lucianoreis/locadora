<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDeLocacoes;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class DetalharLocacaoHandler implements RequestHandlerInterface
{
    public function __construct(private LocacaoRepository $locacoes, private ConsultaDeLocacoes $consulta)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $locacao = $this->locacoes->obter((string) $request->getAttribute('id'));

        return Json::criar([...LocacaoSaida::de($locacao), 'historico' => $this->consulta->historico($locacao->id())]);
    }
}
