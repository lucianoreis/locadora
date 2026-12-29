<?php

declare(strict_types=1);

use Laminas\Stratigility\Middleware\ErrorHandler;
use Locadora\Api\Middleware\AutenticacaoPorTokenMiddleware;
use Locadora\Api\Middleware\ErroDeDominioMiddleware;
use Locadora\Api\Middleware\ExigirPerfilMiddleware;
use Mezzio\Application;
use Mezzio\Helper\BodyParams\BodyParamsMiddleware;
use Mezzio\ProblemDetails\ProblemDetailsMiddleware;
use Mezzio\ProblemDetails\ProblemDetailsNotFoundHandler;
use Mezzio\Router\Middleware\DispatchMiddleware;
use Mezzio\Router\Middleware\MethodNotAllowedMiddleware;
use Mezzio\Router\Middleware\RouteMiddleware;

return static function (Application $app): void {
    $app->pipe(ErrorHandler::class);
    $app->pipe(ProblemDetailsMiddleware::class);   // erros inesperados: 500 em JSON
    $app->pipe(ErroDeDominioMiddleware::class);    // erros do negócio: 401, 404, 409, 422, 429
    $app->pipe(BodyParamsMiddleware::class);
    $app->pipe(RouteMiddleware::class);
    $app->pipe(MethodNotAllowedMiddleware::class);
    $app->pipe(AutenticacaoPorTokenMiddleware::class);
    $app->pipe(ExigirPerfilMiddleware::class);
    $app->pipe(DispatchMiddleware::class);
    $app->pipe(ProblemDetailsNotFoundHandler::class);
};
