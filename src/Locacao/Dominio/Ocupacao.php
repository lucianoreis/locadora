<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Periodo;

/**
 * Quantos carros de uma categoria estão comprometidos ao mesmo tempo.
 *
 * Contar locações que cruzam o período não basta: duas locações em sequência (dias 1-3 e 3-5)
 * cabem no mesmo carro. O que limita é o pico simultâneo.
 */
final class Ocupacao
{
    /** @param iterable<Periodo> $ocupados */
    public static function pico(Periodo $alvo, iterable $ocupados): int
    {
        $de = $alvo->inicio()->getTimestamp();
        $ate = $alvo->fim()->getTimestamp();

        $variacao = [];
        foreach ($ocupados as $periodo) {
            $inicio = max($de, $periodo->inicio()->getTimestamp());
            $fim = min($ate, $periodo->fim()->getTimestamp());
            if ($inicio < $fim) {
                $variacao[$inicio] = ($variacao[$inicio] ?? 0) + 1;
                $variacao[$fim] = ($variacao[$fim] ?? 0) - 1;
            }
        }
        ksort($variacao);

        $atual = $pico = 0;
        foreach ($variacao as $delta) {
            $atual += $delta;
            $pico = max($pico, $atual);
        }

        return $pico;
    }
}
