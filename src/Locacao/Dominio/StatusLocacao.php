<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

enum StatusLocacao: string
{
    case Reservada = 'reservada';
    case EmAndamento = 'em_andamento';
    case Encerrada = 'encerrada';
    case Cancelada = 'cancelada';
    case NaoCompareceu = 'nao_compareceu';

    public function rotulo(): string
    {
        return match ($this) {
            self::Reservada => 'Reservada',
            self::EmAndamento => 'Em andamento',
            self::Encerrada => 'Encerrada',
            self::Cancelada => 'Cancelada',
            self::NaoCompareceu => 'Não compareceu',
        };
    }
}
