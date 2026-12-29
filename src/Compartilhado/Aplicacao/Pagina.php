<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Aplicacao;

/** Uma página de resultados de consulta. */
final readonly class Pagina
{
    /** @param list<array<string, mixed>> $itens */
    public function __construct(
        public array $itens,
        public int $total,
        public int $pagina,
        public int $porPagina,
    ) {
    }
}
