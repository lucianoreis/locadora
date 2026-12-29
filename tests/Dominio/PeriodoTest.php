<?php

declare(strict_types=1);

namespace Locadora\Testes\Dominio;

use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PeriodoTest extends TestCase
{
    #[DataProvider('duracoes')]
    public function testDiariasComToleranciaDeUmaHora(string $fim, int $esperado): void
    {
        $periodo = new Periodo(new \DateTimeImmutable('2027-01-10 10:00'), new \DateTimeImmutable($fim));

        self::assertSame($esperado, $periodo->diarias(60));
    }

    /** @return array<string, array{string, int}> */
    public static function duracoes(): array
    {
        return [
            'poucas horas valem uma diária' => ['2027-01-10 12:00', 1],
            'um dia exato' => ['2027-01-11 10:00', 1],
            'dentro da tolerância' => ['2027-01-11 11:00', 1],
            'passou da tolerância' => ['2027-01-11 11:01', 2],
        ];
    }

    public function testFimPrecisaSerDepoisDoInicio(): void
    {
        $this->expectException(RegraViolada::class);
        new Periodo(new \DateTimeImmutable('2027-01-10'), new \DateTimeImmutable('2027-01-10'));
    }
}
