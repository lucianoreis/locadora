<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Infra;

use Psr\Clock\ClockInterface;

final class RelogioDoSistema implements ClockInterface
{
    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }
}
