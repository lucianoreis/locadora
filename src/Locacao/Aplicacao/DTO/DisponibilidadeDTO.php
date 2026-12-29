<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\DTO;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Frota\Dominio\Categoria;

/** Uma categoria no período consultado: quantos carros restam e quanto custa. */
final readonly class DisponibilidadeDTO
{
    public function __construct(
        public Categoria $categoria,
        public int $livres,
        public int $diarias,
        public Dinheiro $total,
    ) {
    }
}
