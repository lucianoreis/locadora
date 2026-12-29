<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Locacao\Aplicacao\DTO\AdicionalDTO;
use Locadora\Locacao\Dominio\Adicional;
use Locadora\Locacao\Dominio\AdicionalRepository;

final readonly class AtualizarAdicionalService
{
    public function __construct(private Transacao $transacao, private AdicionalRepository $adicionais)
    {
    }

    public function executar(string $id, AdicionalDTO $dados): Adicional
    {
        return $this->transacao->executar(function () use ($id, $dados) {
            $adicional = $this->adicionais->obter($id);
            $outro = $this->adicionais->porCodigo($dados->codigo);
            if ($outro !== null && $outro->id() !== $id) {
                throw new Conflito('adicional_ja_existe', 'Já existe um adicional com este código.');
            }
            $adicional->atualizar($dados->codigo, $dados->nome, Dinheiro::deCentavos($dados->valorDiariaCentavos), $dados->ativo);

            return $adicional;
        });
    }
}
