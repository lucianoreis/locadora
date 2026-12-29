<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Clock\ClockInterface;

final readonly class CancelarLocacaoService
{
    public function __construct(
        private Transacao $transacao,
        private LocacaoRepository $locacoes,
        private PoliticaDeCobranca $politica,
        private ClockInterface $relogio,
    ) {
    }

    /** @param string|null $clienteId informado quando quem cancela é o cliente, que só alcança as próprias locações */
    public function executar(string $locacaoId, string $motivo, ?string $clienteId = null): Locacao
    {
        return $this->transacao->executar(function () use ($locacaoId, $motivo, $clienteId) {
            $locacao = $this->locacoes->obterParaAlterar($locacaoId);
            if ($clienteId !== null && !$locacao->pertenceA($clienteId)) {
                throw new NaoEncontrado('locacao_nao_encontrada', 'Locação não encontrada.');
            }
            $locacao->cancelar($motivo, $this->politica, $this->relogio->now());

            return $locacao;
        });
    }
}
