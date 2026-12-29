<?php

declare(strict_types=1);

namespace Locadora\Testes\Dominio;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Locacao\Dominio\Adicional;
use Locadora\Locacao\Dominio\AdicionalEscolhido;
use Locadora\Locacao\Dominio\Avaria;
use Locadora\Locacao\Dominio\Evento\LocacaoReservada;
use Locadora\Locacao\Dominio\FormaDePagamento;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Locadora\Locacao\Dominio\StatusLocacao;
use Locadora\Locacao\Dominio\TarifaContratada;
use PHPUnit\Framework\TestCase;

final class LocacaoTest extends TestCase
{
    private PoliticaDeCobranca $politica;
    private \DateTimeImmutable $agora;

    protected function setUp(): void
    {
        $this->politica = new PoliticaDeCobranca(60, 20, 6000, 48);
        $this->agora = new \DateTimeImmutable('2027-01-04 10:00');
    }

    public function testReservaCobraDiariasEAdicionais(): void
    {
        $cadeirinha = new Adicional('cadeirinha', 'Cadeirinha', Dinheiro::deCentavos(1500));
        $locacao = $this->reservar([new AdicionalEscolhido($cadeirinha, 2)]);

        self::assertSame(StatusLocacao::Reservada, $locacao->status());
        self::assertSame(3 * 10000 + 3 * 2 * 1500, $locacao->total()->centavos());
        self::assertInstanceOf(LocacaoReservada::class, $locacao->liberarEventos()[0]);
    }

    public function testDevolucaoNoPrazoNaoAcrescentaNada(): void
    {
        $locacao = $this->emAndamento();
        $locacao->devolver(1300, 8, '', [], $this->politica, new \DateTimeImmutable('2027-01-13 10:59'));

        self::assertSame(StatusLocacao::Encerrada, $locacao->status());
        self::assertSame(30000, $locacao->total()->centavos());
    }

    public function testDevolucaoSomaAtrasoKmCombustivelEAvaria(): void
    {
        $locacao = $this->emAndamento();
        // 1 dia de atraso; franquia de 100 km x 4 diárias = 400; rodou 450; faltam 2/8 de tanque
        $locacao->devolver(1450, 6, '', [new Avaria('Risco na porta', Dinheiro::deCentavos(25000))], $this->politica, new \DateTimeImmutable('2027-01-14 09:00'));

        self::assertSame(30000 + 12000 + 50 * 80 + 2 * 6000 + 25000, $locacao->total()->centavos());
    }

    public function testCancelamentoAntecipadoEGratisELiberaReembolso(): void
    {
        $locacao = $this->reservar();
        $locacao->registrarPagamento(FormaDePagamento::Pix, Dinheiro::deCentavos(30000), $this->agora);
        $locacao->cancelar('Mudança de planos', $this->politica, $this->agora);

        self::assertSame(-30000, $locacao->saldo()->centavos());
        $locacao->registrarReembolso(FormaDePagamento::Pix, Dinheiro::deCentavos(30000), $this->agora);
        self::assertSame(0, $locacao->saldo()->centavos());
    }

    public function testCancelamentoEmCimaDaHoraCobraUmaDiaria(): void
    {
        $locacao = $this->reservar();
        $locacao->cancelar('Imprevisto', $this->politica, new \DateTimeImmutable('2027-01-09 10:00'));

        self::assertSame(10000, $locacao->total()->centavos());
    }

    public function testNaoComparecimentoSoDepoisDaTolerancia(): void
    {
        $locacao = $this->reservar();
        self::assertErro('dentro_da_tolerancia', fn () => $locacao->registrarNaoComparecimento($this->politica, new \DateTimeImmutable('2027-01-10 10:30')));

        $locacao->registrarNaoComparecimento($this->politica, new \DateTimeImmutable('2027-01-10 11:00'));
        self::assertSame(StatusLocacao::NaoCompareceu, $locacao->status());
    }

    public function testTransicoesProibidas(): void
    {
        self::assertErro('status_invalido', fn () => $this->reservar()->devolver(1000, 8, '', [], $this->politica, $this->agora));
        self::assertErro('status_invalido', fn () => $this->emAndamento()->cancelar('Tarde demais', $this->politica, $this->agora));
        self::assertErro('retirada_antecipada', fn () => $this->reservar()->retirar('v', 'ABC1D23', 1000, 8, '', $this->agora));
    }

    public function testPagamentoNaoPassaDoSaldo(): void
    {
        self::assertErro('pagamento_acima_do_saldo', fn () => $this->reservar()->registrarPagamento(FormaDePagamento::Pix, Dinheiro::deCentavos(30001), $this->agora));
    }

    /** @param list<AdicionalEscolhido> $adicionais */
    private function reservar(array $adicionais = []): Locacao
    {
        return Locacao::reservar(
            'cliente',
            'categoria',
            new Periodo(new \DateTimeImmutable('2027-01-10 10:00'), new \DateTimeImmutable('2027-01-13 10:00')),
            new TarifaContratada(Dinheiro::deCentavos(10000), Dinheiro::deCentavos(70000), 100, Dinheiro::deCentavos(80)),
            $adicionais,
            $this->politica,
            $this->agora,
        );
    }

    private function emAndamento(): Locacao
    {
        $locacao = $this->reservar();
        $locacao->retirar('veiculo', 'ABC1D23', 1000, 8, '', new \DateTimeImmutable('2027-01-10 10:00'));

        return $locacao;
    }

    private static function assertErro(string $codigo, callable $acao): void
    {
        try {
            $acao();
        } catch (RegraViolada $e) {
            self::assertSame($codigo, $e->codigo);

            return;
        }
        self::fail("Esperava o erro $codigo.");
    }
}
