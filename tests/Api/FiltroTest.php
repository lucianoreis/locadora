<?php

declare(strict_types=1);

namespace Locadora\Testes\Api;

use Locadora\Api\Entrada\CategoriaFiltro;
use Locadora\Api\Entrada\DevolucaoFiltro;
use Locadora\Api\Entrada\DisponibilidadeFiltro;
use Locadora\Api\Entrada\EntradaInvalida;
use PHPUnit\Framework\TestCase;

final class FiltroTest extends TestCase
{
    private const CATEGORIA = ['codigo' => 'ECO', 'nome' => 'Econômico', 'diariaCentavos' => 12000, 'caucaoCentavos' => 0, 'valorKmExcedenteCentavos' => 0];

    public function testFalsoEZeroSaoValoresValidos(): void
    {
        $dto = (new CategoriaFiltro())->paraDTO([...self::CATEGORIA, 'ativa' => false, 'kmLivrePorDia' => 0]);

        self::assertFalse($dto->ativa);
        self::assertSame(0, $dto->kmLivrePorDia);
    }

    public function testOpcionaisAusentesUsamOPadrao(): void
    {
        $dto = (new CategoriaFiltro())->paraDTO(self::CATEGORIA);

        self::assertTrue($dto->ativa);
        self::assertNull($dto->kmLivrePorDia);
    }

    public function testApontaOCampoDentroDaLista(): void
    {
        $this->assertCampos(
            ['quilometragem', 'combustivel', 'avarias.0.descricao'],
            static fn () => (new DevolucaoFiltro())->paraDTO(['quilometragem' => '10', 'avarias' => [['valorCentavos' => 5]]]),
        );
    }

    public function testRecusaDataForaDoPadraoIso(): void
    {
        $this->assertCampos(
            ['retirada', 'devolucao'],
            static fn () => (new DisponibilidadeFiltro())->validar(['retirada' => '10/01/2027', 'devolucao' => '2027-02-31T10:00:00']),
        );
    }

    /** @param list<string> $campos */
    private function assertCampos(array $campos, callable $acao): void
    {
        try {
            $acao();
        } catch (EntradaInvalida $e) {
            self::assertSame($campos, array_keys($e->campos));

            return;
        }
        self::fail('Esperava uma entrada inválida.');
    }
}
