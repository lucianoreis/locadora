<?php

declare(strict_types=1);

namespace Locadora\Api\Handler\Admin\Painel;

use Locadora\Api\Saida\Json;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDoPainel;
use Psr\Clock\ClockInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class ResumoHandler implements RequestHandlerInterface
{
    public function __construct(private ConsultaDoPainel $consulta, private ClockInterface $relogio)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return Json::criar($this->consulta->resumo($this->relogio->now()));
    }
}
