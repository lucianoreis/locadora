<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class LocacaoReservada extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public string $codigo, public int $totalCentavos)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        return 'Reserva criada, total previsto de '.Dinheiro::deCentavos($this->totalCentavos)->formatado();
    }
}
