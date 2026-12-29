<?php

declare(strict_types=1);

namespace Locadora\Api;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        // Handlers, filtros e middlewares são montados pela ReflectionBasedAbstractFactory.
        return [];
    }
}
