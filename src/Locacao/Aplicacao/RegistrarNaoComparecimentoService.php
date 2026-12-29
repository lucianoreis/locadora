<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Clock\ClockInterface;

final readonly class RegistrarNaoComparecimentoService
{
    public function __construct(
        private Transacao $transacao,
        private LocacaoRepository $locacoes,
        private PoliticaDeCobranca $politica,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(string $locacaoId): Locacao
    {
        return $this->transacao->executar(function () use ($locacaoId) {
            $locacao = $this->locacoes->obterParaAlterar($locacaoId);
            $locacao->registrarNaoComparecimento($this->politica, $this->relogio->now());

            return $locacao;
        });
    }
}
