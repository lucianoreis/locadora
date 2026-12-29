<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;

/** Só existe dentro de uma Locacao; ninguém o cria ou busca por fora do agregado. */
class ItemDaFatura
{
    private ?int $id = null;
    private Locacao $locacao;
    private TipoItem $tipo;
    private string $descricao;
    private int $quantidade;
    private Dinheiro $valorUnitario;

    public function __construct(Locacao $locacao, Cobranca $cobranca)
    {
        $this->locacao = $locacao;
        $this->tipo = $cobranca->tipo;
        $this->descricao = $cobranca->descricao;
        $this->quantidade = $cobranca->quantidade;
        $this->valorUnitario = $cobranca->valorUnitario;
    }

    public function tipo(): TipoItem
    {
        return $this->tipo;
    }

    public function descricao(): string
    {
        return $this->descricao;
    }

    public function quantidade(): int
    {
        return $this->quantidade;
    }

    public function valorUnitario(): Dinheiro
    {
        return $this->valorUnitario;
    }

    public function total(): Dinheiro
    {
        return $this->valorUnitario->vezes($this->quantidade);
    }
}
