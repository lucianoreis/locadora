<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/**
 * Valor em reais guardado em centavos inteiros. Nunca use float para dinheiro.
 *
 * Os objetos de valor mapeados são imutáveis por não terem setters, e não por "readonly":
 * o Doctrine precisa reescrever as propriedades ao recarregar a entidade com lock.
 */
final class Dinheiro
{
    private int $centavos;

    private function __construct(int $centavos)
    {
        $this->centavos = $centavos;
    }

    public static function deCentavos(int $centavos): self
    {
        return new self($centavos);
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function centavos(): int
    {
        return $this->centavos;
    }

    public function somar(self $outro): self
    {
        return new self($this->centavos + $outro->centavos);
    }

    public function subtrair(self $outro): self
    {
        return new self($this->centavos - $outro->centavos);
    }

    public function vezes(int $quantidade): self
    {
        return new self($this->centavos * $quantidade);
    }

    /** Ex.: 20 => 120% do valor. Arredonda para o centavo mais próximo. */
    public function comAcrescimo(int $percentual): self
    {
        return new self((int) round($this->centavos * (100 + $percentual) / 100));
    }

    public function maiorQue(self $outro): bool
    {
        return $this->centavos > $outro->centavos;
    }

    public function negativo(): bool
    {
        return $this->centavos < 0;
    }

    public function formatado(): string
    {
        return ($this->centavos < 0 ? '-' : '').'R$ '.number_format(abs($this->centavos) / 100, 2, ',', '.');
    }
}
