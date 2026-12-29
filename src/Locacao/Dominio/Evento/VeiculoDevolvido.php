<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class VeiculoDevolvido extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public string $veiculoId, public int $kmRodados, public int $totalCentavos)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        return sprintf('Veículo devolvido após %d km, total final de %s', $this->kmRodados, Dinheiro::deCentavos($this->totalCentavos)->formatado());
    }
}
