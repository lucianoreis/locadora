<?php

declare(strict_types=1);

use Laminas\ServiceManager\AbstractFactory\ReflectionBasedAbstractFactory;

return [
    'debug' => false,
    'fuso_horario' => 'America/Cuiaba',

    // Monta services, handlers e repositórios pelos tipos do construtor.
    'dependencies' => [
        'abstract_factories' => [ReflectionBasedAbstractFactory::class],
    ],
];
