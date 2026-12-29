<?php

declare(strict_types=1);

namespace Locadora\Testes\Dominio;

use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\Cnh;
use Locadora\Clientes\Dominio\Cpf;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;
use PHPUnit\Framework\TestCase;

final class ClienteTest extends TestCase
{
    public function testClienteAptoNaoGeraErro(): void
    {
        $this->expectNotToPerformAssertions();
        $this->cliente()->garantirAptoPara($this->periodo());
    }

    public function testIdadeMinimaNaRetirada(): void
    {
        $this->cliente(nascimento: '2006-01-10')->garantirAptoPara($this->periodo()); // faz 21 no dia
        $this->esperar('idade_minima', $this->cliente(nascimento: '2006-01-11'));
    }

    public function testCnhPrecisaValerAteOFim(): void
    {
        $this->cliente(validade: '2027-01-13')->garantirAptoPara($this->periodo());
        $this->esperar('cnh_vencida', $this->cliente(validade: '2027-01-12'));
    }

    public function testCnhSoDeMotoNaoServe(): void
    {
        $this->esperar('cnh_categoria', $this->cliente(categoria: 'A'));
    }

    public function testBloqueadoNaoLocaEOMotivoNaoVaza(): void
    {
        $cliente = $this->cliente();
        $cliente->bloquear('Fraude no cartão');
        $e = $this->esperar('cliente_bloqueado', $cliente);
        self::assertStringNotContainsString('Fraude', $e->getMessage());
    }

    public function testCpfComDigitoErrado(): void
    {
        $this->expectException(RegraViolada::class);
        new Cpf('529.982.247-26');
    }

    private function esperar(string $codigo, Cliente $cliente): RegraViolada
    {
        try {
            $cliente->garantirAptoPara($this->periodo());
        } catch (RegraViolada $e) {
            self::assertSame($codigo, $e->codigo);

            return $e;
        }
        self::fail("Esperava o erro $codigo.");
    }

    private function cliente(string $nascimento = '1990-05-20', string $categoria = 'B', string $validade = '2030-01-01'): Cliente
    {
        return new Cliente('Ana Teste', new Cpf('529.982.247-25'), 'ana@example.com', '65 99999-0000', new \DateTimeImmutable($nascimento), new Cnh('12345678901', $categoria, new \DateTimeImmutable($validade)), new \DateTimeImmutable('2027-01-01'));
    }

    private function periodo(): Periodo
    {
        return new Periodo(new \DateTimeImmutable('2027-01-10 10:00'), new \DateTimeImmutable('2027-01-13 10:00'));
    }
}
