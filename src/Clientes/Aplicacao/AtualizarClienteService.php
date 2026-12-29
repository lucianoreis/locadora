<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao;

use Locadora\Clientes\Aplicacao\DTO\AtualizacaoClienteDTO;
use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Clientes\Dominio\Cnh;
use Locadora\Compartilhado\Aplicacao\Transacao;

final readonly class AtualizarClienteService
{
    public function __construct(private Transacao $transacao, private ClienteRepository $clientes)
    {
    }

    public function executar(string $id, AtualizacaoClienteDTO $dados): Cliente
    {
        return $this->transacao->executar(function () use ($id, $dados) {
            $cliente = $this->clientes->obter($id);
            $cliente->atualizar($dados->nome, $dados->telefone, new Cnh($dados->cnhNumero, $dados->cnhCategoria, $dados->cnhValidade));

            return $cliente;
        });
    }
}
