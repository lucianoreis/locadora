<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;

final readonly class AdicionalEscolhido
{
    public function __construct(public Adicional $adicional, public int $quantidade)
    {
        if ($quantidade < 1) {
            throw new RegraViolada('quantidade_invalida', 'A quantidade do adicional precisa ser pelo menos 1.');
        }
    }
}
