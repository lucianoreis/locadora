<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Infra\Doctrine;

/** Converte o timestamptz que vem das consultas SQL para o formato da API. */
final class Data
{
    public static function iso(?string $valor): ?string
    {
        return $valor === null ? null : (new \DateTimeImmutable($valor))
            ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
            ->format(\DATE_ATOM);
    }
}
