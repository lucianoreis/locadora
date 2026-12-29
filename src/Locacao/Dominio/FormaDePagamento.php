<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

enum FormaDePagamento: string
{
    case Pix = 'pix';
    case Credito = 'credito';
    case Debito = 'debito';
    case Dinheiro = 'dinheiro';
}
