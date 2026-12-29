<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/** O pedido colide com algo que já existe: placa, CPF, e-mail... (HTTP 409). */
final class Conflito extends ErroDeDominio
{
}
