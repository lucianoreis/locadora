<?php

declare(strict_types=1);

use Mezzio\Application;

chdir(dirname(__DIR__));
require 'vendor/autoload.php';

(static function (): void {
    $container = require 'config/container.php';
    $app = $container->get(Application::class);
    (require 'config/pipeline.php')($app);
    (require 'config/routes.php')($app);
    $app->run();
})();
