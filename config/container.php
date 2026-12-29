<?php

declare(strict_types=1);

use Laminas\ServiceManager\ServiceManager;

$config = require __DIR__.'/config.php';

// "Que dia é" depende de onde fica a loja.
date_default_timezone_set($config['fuso_horario']);

$dependencias = $config['dependencies'];
$dependencias['services']['config'] = $config;

return new ServiceManager($dependencias);
