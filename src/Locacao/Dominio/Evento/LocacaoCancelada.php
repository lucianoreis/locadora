<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class LocacaoCancelada extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public string $motivo, public int $multaCentavos)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        return 'Reserva cancelada, '.($this->multaCentavos > 0 ? 'multa de '.Dinheiro::deCentavos($this->multaCentavos)->formatado() : 'sem multa');
    }
}
