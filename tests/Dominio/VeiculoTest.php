<?php

declare(strict_types=1);

namespace Locadora\Testes\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Frota\Dominio\Placa;
use Locadora\Frota\Dominio\StatusVeiculo;
use Locadora\Frota\Dominio\Veiculo;
use PHPUnit\Framework\TestCase;

final class VeiculoTest extends TestCase
{
    public function testSoVeiculoDisponivelPodeSerEntregue(): void
    {
        $veiculo = $this->veiculo();
        $veiculo->enviarParaManutencao();

        $this->expectException(RegraViolada::class);
        $veiculo->entregar();
    }

    public function testDevolucaoAtualizaQuilometragemEDestino(): void
    {
        $veiculo = $this->veiculo();
        $veiculo->entregar();
        $veiculo->receber(1500, paraManutencao: true);

        self::assertSame(1500, $veiculo->quilometragem());
        self::assertSame(StatusVeiculo::Manutencao, $veiculo->status());
    }

    public function testVeiculoAlugadoNaoPodeSerBaixado(): void
    {
        $veiculo = $this->veiculo();
        $veiculo->entregar();

        $this->expectException(RegraViolada::class);
        $veiculo->baixar();
    }

    public function testAceitaPlacaAntigaEMercosul(): void
    {
        self::assertSame('ABC1234', (new Placa('abc-1234'))->valor());
        self::assertSame('ABC1D23', (new Placa('ABC1D23'))->valor());
    }

    private function veiculo(): Veiculo
    {
        return new Veiculo(new Placa('ABC1D23'), 'Fiat', 'Argo', 2026, 'Branco', 'categoria', 1000);
    }
}
