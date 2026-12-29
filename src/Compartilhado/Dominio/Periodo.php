<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Dominio;

/** Intervalo [início, fim): quem devolve às 10h não conflita com quem retira às 10h. */
final class Periodo
{
    private \DateTimeImmutable $inicio;
    private \DateTimeImmutable $fim;

    public function __construct(\DateTimeImmutable $inicio, \DateTimeImmutable $fim)
    {
        if ($fim <= $inicio) {
            throw new RegraViolada('periodo_invalido', 'A devolução precisa ser depois da retirada.');
        }
        $this->inicio = $inicio;
        $this->fim = $fim;
    }

    public function inicio(): \DateTimeImmutable
    {
        return self::noFusoDaLoja($this->inicio);
    }

    public function fim(): \DateTimeImmutable
    {
        return self::noFusoDaLoja($this->fim);
    }

    /** Diárias de 24 horas; a tolerância evita cobrar um dia inteiro por alguns minutos. */
    public function diarias(int $toleranciaMinutos): int
    {
        return max(1, self::blocosDe24h($this->inicio, $this->fim, $toleranciaMinutos));
    }

    /** Diárias além do fim combinado; zero dentro da tolerância. */
    public function diariasDeAtraso(\DateTimeImmutable $devolvidoEm, int $toleranciaMinutos): int
    {
        return max(0, self::blocosDe24h($this->fim, $devolvidoEm, $toleranciaMinutos));
    }

    /** O banco devolve o instante certo, mas no fuso dele; "que dia é" depende do fuso da loja. */
    private static function noFusoDaLoja(\DateTimeImmutable $data): \DateTimeImmutable
    {
        return $data->setTimezone(new \DateTimeZone(date_default_timezone_get()));
    }

    private static function blocosDe24h(\DateTimeImmutable $de, \DateTimeImmutable $ate, int $toleranciaMinutos): int
    {
        return (int) ceil(($ate->getTimestamp() - $de->getTimestamp() - $toleranciaMinutos * 60) / 86400);
    }
}
