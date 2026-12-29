<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

enum TipoVistoria: string
{
    case Retirada = 'retirada';
    case Devolucao = 'devolucao';
}
