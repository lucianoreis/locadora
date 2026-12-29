<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class VeiculoRetirado extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public string $veiculoId, public string $placa)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        return "Veículo {$this->placa} entregue ao cliente";
    }
}
