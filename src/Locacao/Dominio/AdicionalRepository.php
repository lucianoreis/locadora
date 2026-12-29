<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

interface AdicionalRepository
{
    public function adicionar(Adicional $adicional): void;

    public function obter(string $id): Adicional;

    public function porCodigo(string $codigo): ?Adicional;

    /** @return list<Adicional> */
    public function todos(bool $somenteAtivos = false): array;
}
