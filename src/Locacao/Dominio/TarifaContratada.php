<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;

/** Cópia da tarifa no momento da reserva: reajustar a categoria não muda contratos já feitos. */
final class TarifaContratada
{
    private Dinheiro $diaria;
    private Dinheiro $caucao;
    /** null = quilometragem livre */
    private ?int $kmLivrePorDia;
    private Dinheiro $valorKmExcedente;

    public function __construct(Dinheiro $diaria, Dinheiro $caucao, ?int $kmLivrePorDia, Dinheiro $valorKmExcedente)
    {
        $this->diaria = $diaria;
        $this->caucao = $caucao;
        $this->kmLivrePorDia = $kmLivrePorDia;
        $this->valorKmExcedente = $valorKmExcedente;
    }

    public function diaria(): Dinheiro
    {
        return $this->diaria;
    }

    public function caucao(): Dinheiro
    {
        return $this->caucao;
    }

    public function kmLivrePorDia(): ?int
    {
        return $this->kmLivrePorDia;
    }

    public function valorKmExcedente(): Dinheiro
    {
        return $this->valorKmExcedente;
    }
}
