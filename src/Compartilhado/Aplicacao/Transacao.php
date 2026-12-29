<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Aplicacao;

/** Um caso de uso = uma transação. Os eventos dos agregados são gravados junto. */
interface Transacao
{
    /**
     * @template T
     *
     * @param callable(): T $operacao
     *
     * @return T
     */
    public function executar(callable $operacao): mixed;
}
