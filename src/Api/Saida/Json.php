<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Laminas\Diactoros\Response\JsonResponse;
use Locadora\Compartilhado\Aplicacao\Pagina;

final class Json
{
    public static function criar(mixed $dados, int $status = 200): JsonResponse
    {
        return new JsonResponse($dados, $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public static function pagina(Pagina $pagina): JsonResponse
    {
        return self::criar([
            'itens' => $pagina->itens,
            'total' => $pagina->total,
            'pagina' => $pagina->pagina,
            'porPagina' => $pagina->porPagina,
        ]);
    }

    public static function dataHora(\DateTimeImmutable $data): string
    {
        return $data->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format(\DATE_ATOM);
    }
}
