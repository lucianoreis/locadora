<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

interface VeiculoRepository
{
    public function adicionar(Veiculo $veiculo): void;

    public function obter(string $id): Veiculo;

    /** Trava o registro até o fim da transação. */
    public function obterParaAlterar(string $id): Veiculo;

    public function porPlaca(Placa $placa): ?Veiculo;

    /** Veículos que contam para a capacidade da categoria: disponíveis ou alugados. */
    public function emOperacao(string $categoriaId): int;
}
