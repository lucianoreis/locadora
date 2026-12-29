<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

abstract class AgregadoRaiz
{
    /** @var list<EventoDeDominio> */
    private array $eventos = [];

    protected function registrar(EventoDeDominio $evento): void
    {
        $this->eventos[] = $evento;
    }

    /** @return list<EventoDeDominio> */
    public function liberarEventos(): array
    {
        $eventos = $this->eventos;
        $this->eventos = [];

        return $eventos;
    }
}
