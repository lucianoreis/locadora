<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao;

use Locadora\Clientes\Aplicacao\DTO\ClienteDTO;
use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Psr\Clock\ClockInterface;

/** Cadastro feito pela equipe no balcão, sem criar login. Pela API pública, veja CriarContaDeClienteService. */
final readonly class CadastrarClienteService
{
    public function __construct(
        private Transacao $transacao,
        private ClienteRepository $clientes,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(ClienteDTO $dados): Cliente
    {
        return $this->transacao->executar(function () use ($dados) {
            $cliente = ClienteMapper::de($dados, $this->relogio->now());
            if ($this->clientes->existeComCpfOuEmail($cliente->cpf(), $cliente->email())) {
                throw new Conflito('cliente_ja_cadastrado', 'Já existe um cliente com este CPF ou e-mail.');
            }
            $this->clientes->adicionar($cliente);

            return $cliente;
        });
    }
}
