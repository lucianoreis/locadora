<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Aplicacao;

final readonly class Paginacao
{
    public const MAXIMO = 100;

    public function __construct(public int $pagina = 1, public int $porPagina = 20)
    {
    }

    public function deslocamento(): int
    {
        return ($this->pagina - 1) * $this->porPagina;
    }
}
