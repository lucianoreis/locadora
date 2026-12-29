<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao;

use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Frota\Aplicacao\DTO\CategoriaDTO;
use Locadora\Frota\Dominio\Categoria;
use Locadora\Frota\Dominio\CategoriaRepository;

/** Reajustar a tarifa vale para as próximas reservas; as já feitas guardam a própria cópia. */
final readonly class AtualizarCategoriaService
{
    public function __construct(private Transacao $transacao, private CategoriaRepository $categorias)
    {
    }

    public function executar(string $id, CategoriaDTO $dados): Categoria
    {
        return $this->transacao->executar(function () use ($id, $dados) {
            $categoria = $this->categorias->obterComTrava($id);
            $outra = $this->categorias->porCodigo($dados->codigo);
            if ($outra !== null && $outra->id() !== $id) {
                throw new Conflito('categoria_ja_existe', 'Já existe uma categoria com este código.');
            }
            $categoria->atualizar($dados->codigo, $dados->nome, $dados->descricao, TarifaMapper::de($dados), $dados->ativa);

            return $categoria;
        });
    }
}
