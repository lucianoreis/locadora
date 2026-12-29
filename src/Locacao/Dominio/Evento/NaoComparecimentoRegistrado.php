<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class NaoComparecimentoRegistrado extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public int $multaCentavos)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        return 'Cliente não compareceu, multa de '.Dinheiro::deCentavos($this->multaCentavos)->formatado();
    }
}
