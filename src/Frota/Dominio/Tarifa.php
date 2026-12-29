<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\RegraViolada;

/** Preço vigente de uma categoria. A locação guarda a própria cópia: veja TarifaContratada. */
final class Tarifa
{
    private Dinheiro $diaria;
    private Dinheiro $caucao;

    /** null = quilometragem livre */
    private ?int $kmLivrePorDia;
    private Dinheiro $valorKmExcedente;

    public function __construct(Dinheiro $diaria, Dinheiro $caucao, ?int $kmLivrePorDia, Dinheiro $valorKmExcedente)
    {
        if ($diaria->centavos() <= 0) {
            throw new RegraViolada('tarifa_invalida', 'A diária precisa ser maior que zero.');
        }
        if ($caucao->negativo() || $valorKmExcedente->negativo() || ($kmLivrePorDia !== null && $kmLivrePorDia < 0)) {
            throw new RegraViolada('tarifa_invalida', 'Valores da tarifa não podem ser negativos.');
        }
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
