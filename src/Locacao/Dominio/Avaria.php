<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\RegraViolada;

/** Dano constatado na vistoria de devolução, com o valor a cobrar do cliente. */
final readonly class Avaria
{
    public string $descricao;

    public function __construct(string $descricao, public Dinheiro $valor)
    {
        $this->descricao = trim($descricao);

        if ($this->descricao === '') {
            throw new RegraViolada('avaria_sem_descricao', 'Descreva a avaria.');
        }

        if ($valor->centavos() <= 0) {
            throw new RegraViolada('avaria_sem_valor', 'O valor da avaria precisa ser maior que zero.');
        }
    }
}
