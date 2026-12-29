<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

enum TipoItem: string
{
    case Diaria = 'diaria';
    case Adicional = 'adicional';
    case Atraso = 'atraso';
    case KmExcedente = 'km_excedente';
    case Combustivel = 'combustivel';
    case Avaria = 'avaria';
    case Multa = 'multa';
}
