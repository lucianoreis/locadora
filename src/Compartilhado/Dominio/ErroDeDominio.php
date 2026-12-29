<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/**
 * Base dos erros que o negócio conhece. O $codigo é estável e vai para a API;
 * a mensagem é para pessoas e pode mudar.
 */
abstract class ErroDeDominio extends \DomainException
{
    final public function __construct(public readonly string $codigo, string $mensagem, ?\Throwable $anterior = null)
    {
        parent::__construct($mensagem, 0, $anterior);
    }
}
