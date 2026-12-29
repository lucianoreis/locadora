<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;

/** Uma linha calculada pela política de cobrança, ainda fora da fatura. */
final readonly class Cobranca
{
    public function __construct(
        public TipoItem $tipo,
        public string $descricao,
        public int $quantidade,
        public Dinheiro $valorUnitario,
    ) {
    }

    public function total(): Dinheiro
    {
        return $this->valorUnitario->vezes($this->quantidade);
    }

    /** @param iterable<self|ItemDaFatura> $linhas */
    public static function somar(iterable $linhas): Dinheiro
    {
        $total = Dinheiro::zero();
        foreach ($linhas as $linha) {
            $total = $total->somar($linha->total());
        }

        return $total;
    }
}
