<?php

declare(strict_types=1);

use Doctrine\DBAL\Driver\PDO\PgSQL\Driver;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Driver\SimplifiedXmlDriver;
use Doctrine\ORM\Mapping\UnderscoreNamingStrategy;
use Locadora\Compartilhado\Infra\Doctrine\ChavesEstrangeiras;
use Roave\PsrContainerDoctrine\EntityManagerFactory;

return [
    'dependencies' => [
        'factories' => [EntityManagerInterface::class => EntityManagerFactory::class],
    ],
    'doctrine' => [
        'connection' => [
            'orm_default' => [
                'driver_class' => Driver::class,
                // host, usuário e senha ficam em local.php
                'params' => ['serverVersion' => '16.0', 'charset' => 'utf8'],
            ],
        ],
        'configuration' => [
            'orm_default' => [
                'naming_strategy' => UnderscoreNamingStrategy::class,
                'enable_native_lazy_objects' => PHP_VERSION_ID >= 80400,
                'proxy_dir' => 'data/cache/proxies',
            ],
        ],
        'event_manager' => [
            'orm_default' => ['subscribers' => [ChavesEstrangeiras::class]],
        ],
        'driver' => [
            // Cada contexto acrescenta aqui a própria pasta de XML, no ConfigProvider dele.
            'orm_default' => ['class' => SimplifiedXmlDriver::class],
        ],
    ],
];
