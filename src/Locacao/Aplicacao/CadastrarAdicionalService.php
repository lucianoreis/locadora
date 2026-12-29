<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Locacao\Aplicacao\DTO\AdicionalDTO;
use Locadora\Locacao\Dominio\Adicional;
use Locadora\Locacao\Dominio\AdicionalRepository;

final readonly class CadastrarAdicionalService
{
    public function __construct(private Transacao $transacao, private AdicionalRepository $adicionais)
    {
    }

    public function executar(AdicionalDTO $dados): Adicional
    {
        return $this->transacao->executar(function () use ($dados) {
            if ($this->adicionais->porCodigo($dados->codigo) !== null) {
                throw new Conflito('adicional_ja_existe', 'Já existe um adicional com este código.');
            }
            $adicional = new Adicional($dados->codigo, $dados->nome, Dinheiro::deCentavos($dados->valorDiariaCentavos), $dados->ativo);
            $this->adicionais->adicionar($adicional);

            return $adicional;
        });
    }
}
