<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\RegraViolada;
use Locadora\Locacao\Aplicacao\DTO\PagamentoDTO;
use Locadora\Locacao\Dominio\FormaDePagamento;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Psr\Clock\ClockInterface;

final readonly class RegistrarPagamentoService
{
    public function __construct(private Transacao $transacao, private LocacaoRepository $locacoes, private ClockInterface $relogio)
    {
    }

    public function executar(string $locacaoId, PagamentoDTO $dados): Locacao
    {
        return $this->transacao->executar(function () use ($locacaoId, $dados) {
            $locacao = $this->locacoes->obterParaAlterar($locacaoId);
            $forma = FormaDePagamento::tryFrom($dados->forma) ?? throw new RegraViolada('forma_invalida', 'Forma de pagamento desconhecida.');
            $locacao->registrarPagamento($forma, Dinheiro::deCentavos($dados->valorCentavos), $this->relogio->now());

            return $locacao;
        });
    }
}
