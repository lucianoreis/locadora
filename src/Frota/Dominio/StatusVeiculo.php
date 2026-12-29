<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

enum StatusVeiculo: string
{
    case Disponivel = 'disponivel';
    case Alugado = 'alugado';
    case Manutencao = 'manutencao';
    case Baixado = 'baixado';

    public function rotulo(): string
    {
        return match ($this) {
            self::Disponivel => 'Disponível',
            self::Alugado => 'Alugado',
            self::Manutencao => 'Em manutenção',
            self::Baixado => 'Baixado',
        };
    }
}
