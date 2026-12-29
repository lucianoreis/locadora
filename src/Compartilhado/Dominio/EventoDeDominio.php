<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/** Algo relevante que já aconteceu. As propriedades públicas da subclasse são os dados do evento. */
abstract readonly class EventoDeDominio
{
    public function __construct(public string $agregadoId, public \DateTimeImmutable $ocorridoEm)
    {
    }

    /** Frase para o histórico exibido à equipe. */
    abstract public function descricao(): string;
}
