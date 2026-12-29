<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

interface CategoriaRepository
{
    public function adicionar(Categoria $categoria): void;

    public function obter(string $id): Categoria;

    /**
     * Trava a categoria até o fim da transação. É a "fila" que impede duas reservas
     * simultâneas de ocuparem a mesma última vaga.
     */
    public function obterComTrava(string $id): Categoria;

    public function porCodigo(string $codigo): ?Categoria;

    /** @return list<Categoria> */
    public function todas(bool $somenteAtivas = false): array;
}
