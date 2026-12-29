<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

/** O JSON não tem o formato esperado (HTTP 422, com a lista de campos). */
final class EntradaInvalida extends \RuntimeException
{
    /** @param array<string, string> $campos */
    public function __construct(public readonly array $campos)
    {
        parent::__construct('Há campos inválidos na requisição.');
    }
}
