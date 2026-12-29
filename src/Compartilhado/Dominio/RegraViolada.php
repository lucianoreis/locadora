<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/** A operação é compreensível, mas o negócio não a permite (HTTP 422). */
final class RegraViolada extends ErroDeDominio
{
}
