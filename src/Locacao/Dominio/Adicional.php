<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\Identificador;
use Locadora\Compartilhado\Dominio\RegraViolada;

/** Opcional cobrado por dia: proteção, cadeirinha, condutor extra... */
class Adicional
{
    private string $id;
    private string $codigo;
    private string $nome;
    private Dinheiro $valorDiaria;
    private bool $ativo;

    public function __construct(string $codigo, string $nome, Dinheiro $valorDiaria, bool $ativo = true)
    {
        $this->id = Identificador::novo();
        $this->atualizar($codigo, $nome, $valorDiaria, $ativo);
    }

    public function atualizar(string $codigo, string $nome, Dinheiro $valorDiaria, bool $ativo): void
    {
        if ($valorDiaria->negativo()) {
            throw new RegraViolada('tarifa_invalida', 'O valor do adicional não pode ser negativo.');
        }
        $this->codigo = self::normalizarCodigo($codigo);
        $this->nome = trim($nome);
        $this->valorDiaria = $valorDiaria;
        $this->ativo = $ativo;
    }

    public static function normalizarCodigo(string $codigo): string
    {
        return mb_strtolower(trim($codigo));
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

    public function valorDiaria(): Dinheiro
    {
        return $this->valorDiaria;
    }

    public function ativo(): bool
    {
        return $this->ativo;
    }
}
