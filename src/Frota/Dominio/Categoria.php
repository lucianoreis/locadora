<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

use Locadora\Compartilhado\Dominio\Identificador;

/** Grupo tarifário (Econômico, SUV...). O cliente reserva a categoria, não um carro específico. */
class Categoria
{
    private string $id;
    private string $codigo;
    private string $nome;
    private string $descricao;
    private Tarifa $tarifa;
    private bool $ativa;

    public function __construct(string $codigo, string $nome, string $descricao, Tarifa $tarifa, bool $ativa = true)
    {
        $this->id = Identificador::novo();
        $this->atualizar($codigo, $nome, $descricao, $tarifa, $ativa);
    }

    public function atualizar(string $codigo, string $nome, string $descricao, Tarifa $tarifa, bool $ativa): void
    {
        $this->codigo = self::normalizarCodigo($codigo);
        $this->nome = trim($nome);
        $this->descricao = trim($descricao);
        $this->tarifa = $tarifa;
        $this->ativa = $ativa;
    }

    public static function normalizarCodigo(string $codigo): string
    {
        return mb_strtoupper(trim($codigo));
    }

    public function id(): string
    {
        return $this->id;
    }

    public function codigo(): string
    {
        return $this->codigo;
    }

    public function nome(): string
    {
        return $this->nome;
    }

    public function descricao(): string
    {
        return $this->descricao;
    }

    public function tarifa(): Tarifa
    {
        return $this->tarifa;
    }

    public function ativa(): bool
    {
        return $this->ativa;
    }
}
