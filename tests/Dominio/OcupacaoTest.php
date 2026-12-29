<?php

declare(strict_types=1);

namespace Locadora\Testes\Dominio;

use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Locacao\Dominio\Ocupacao;
use PHPUnit\Framework\TestCase;

final class OcupacaoTest extends TestCase
{
    public function testLocacoesEmSequenciaCabemNoMesmoCarro(): void
    {
        self::assertSame(1, Ocupacao::pico(self::dias(1, 5), [self::dias(1, 3), self::dias(3, 5)]));
    }

    public function testContaOPicoSimultaneo(): void
    {
        self::assertSame(2, Ocupacao::pico(self::dias(1, 10), [self::dias(1, 4), self::dias(3, 6), self::dias(7, 9)]));
    }

    public function testIgnoraOQueEstaForaDoPeriodo(): void
    {
        self::assertSame(0, Ocupacao::pico(self::dias(5, 8), [self::dias(1, 5), self::dias(8, 9)]));
    }

    private static function dias(int $de, int $ate): Periodo
    {
        return new Periodo(new \DateTimeImmutable("2027-01-$de 10:00"), new \DateTimeImmutable("2027-01-$ate 10:00"));
    }
}
