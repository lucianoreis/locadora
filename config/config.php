<?php

declare(strict_types=1);

use Laminas\ConfigAggregator\ConfigAggregator;
use Laminas\ConfigAggregator\PhpFileProvider;

return (new ConfigAggregator([
    Laminas\Diactoros\ConfigProvider::class,
    Laminas\HttpHandlerRunner\ConfigProvider::class,
    Mezzio\ConfigProvider::class,
    Mezzio\Helper\ConfigProvider::class,
    Mezzio\ProblemDetails\ConfigProvider::class,
    Mezzio\Router\ConfigProvider::class,
    Mezzio\Router\FastRouteRouter\ConfigProvider::class,

    Locadora\Compartilhado\ConfigProvider::class,
    Locadora\Frota\ConfigProvider::class,
    Locadora\Clientes\ConfigProvider::class,
    Locadora\Locacao\ConfigProvider::class,
    Locadora\Acesso\ConfigProvider::class,
    Locadora\Api\ConfigProvider::class,

    // *.global.php vai para o repositório; *.local.php fica só na máquina
    new PhpFileProvider(__DIR__.'/autoload/{{,*.}global,{,*.}local}.php'),
]))->getMergedConfig();
