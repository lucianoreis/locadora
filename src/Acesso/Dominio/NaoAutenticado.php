<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

use Locadora\Compartilhado\Dominio\ErroDeDominio;

/** Credenciais ou token inválidos (HTTP 401). */
final class NaoAutenticado extends ErroDeDominio
{
}
