<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;

/** Estado do veículo ao sair e ao voltar. */
class Vistoria
{
    public const TANQUE_CHEIO = 8;

    private ?int $id = null;
    private Locacao $locacao;
    private TipoVistoria $tipo;
    private int $quilometragem;
    /** Em oitavos de tanque, como no marcador do painel: 0 (vazio) a 8 (cheio). */
    private int $combustivel;
    private string $observacoes;
    private \DateTimeImmutable $realizadaEm;

    public function __construct(Locacao $locacao, TipoVistoria $tipo, int $quilometragem, int $combustivel, string $observacoes, \DateTimeImmutable $realizadaEm)
    {
        if ($combustivel < 0 || $combustivel > self::TANQUE_CHEIO) {
            throw new RegraViolada('combustivel_invalido', 'O combustível é informado em oitavos de tanque, de 0 a 8.');
        }
        $this->locacao = $locacao;
        $this->tipo = $tipo;
        $this->quilometragem = $quilometragem;
        $this->combustivel = $combustivel;
        $this->observacoes = trim($observacoes);
        $this->realizadaEm = $realizadaEm;
    }

    public function tipo(): TipoVistoria
    {
        return $this->tipo;
    }

    public function quilometragem(): int
    {
        return $this->quilometragem;
    }

    public function combustivel(): int
    {
        return $this->combustivel;
    }

    public function observacoes(): string
    {
        return $this->observacoes;
    }

    public function realizadaEm(): \DateTimeImmutable
    {
        return $this->realizadaEm;
    }
}
