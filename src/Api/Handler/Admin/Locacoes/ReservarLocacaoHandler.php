<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Locacoes;

use Locadora\Api\Entrada\ReservaDeBalcaoFiltro;
use Locadora\Api\Saida\Json;
use Locadora\Api\Saida\LocacaoSaida;
use Locadora\Locacao\Aplicacao\ReservarLocacaoService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** No balcão, o operador informa para qual cliente é a reserva. */
final readonly class ReservarLocacaoHandler implements RequestHandlerInterface
{
    public function __construct(private ReservaDeBalcaoFiltro $filtro, private ReservarLocacaoService $service)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $corpo = $request->getParsedBody();
        $reserva = $this->filtro->paraDTO($corpo);

        return Json::criar(LocacaoSaida::de($this->service->executar($corpo['clienteId'], $reserva)), 201);
    }
}
