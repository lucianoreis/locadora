<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;

/** Entrada (valor positivo) ou reembolso (valor negativo). Nunca é editado nem apagado. */
class Pagamento
{
    private ?int $id = null;
    private Locacao $locacao;
    private FormaDePagamento $forma;
    private Dinheiro $valor;
    private \DateTimeImmutable $registradoEm;

    public function __construct(Locacao $locacao, FormaDePagamento $forma, Dinheiro $valor, \DateTimeImmutable $registradoEm)
    {
        $this->locacao = $locacao;
        $this->forma = $forma;
        $this->valor = $valor;
        $this->registradoEm = $registradoEm;
    }

    public function forma(): FormaDePagamento
    {
        return $this->forma;
    }

    public function valor(): Dinheiro
    {
        return $this->valor;
    }

    public function registradoEm(): \DateTimeImmutable
    {
        return $this->registradoEm;
    }
}
