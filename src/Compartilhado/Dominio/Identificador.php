<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

use Ramsey\Uuid\Uuid;

final class Identificador
{
    /** UUID v7: gerado na aplicação e ordenável por tempo, o que é bom para o índice do banco. */
    public static function novo(): string
    {
        return Uuid::uuid7()->toString();
    }
}
