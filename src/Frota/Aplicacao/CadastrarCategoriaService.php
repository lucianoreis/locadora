<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Frota\Aplicacao\DTO\CategoriaDTO;
use Locadora\Frota\Dominio\Categoria;
use Locadora\Frota\Dominio\CategoriaRepository;

final readonly class CadastrarCategoriaService
{
    public function __construct(private Transacao $transacao, private CategoriaRepository $categorias)
    {
    }

    public function executar(CategoriaDTO $dados): Categoria
    {
        return $this->transacao->executar(function () use ($dados) {
            if ($this->categorias->porCodigo($dados->codigo) !== null) {
                throw new Conflito('categoria_ja_existe', 'Já existe uma categoria com este código.');
            }
            $categoria = new Categoria($dados->codigo, $dados->nome, $dados->descricao, TarifaMapper::de($dados), $dados->ativa);
            $this->categorias->adicionar($categoria);

            return $categoria;
        });
    }
}
