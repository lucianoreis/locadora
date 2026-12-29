<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Aplicacao\DTO\ContaDeClienteDTO;
use Locadora\Acesso\Dominio\Usuario;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Clientes\Aplicacao\ClienteMapper;
use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Psr\Clock\ClockInterface;

/** Autocadastro: cliente e login nascem na mesma transação, para não sobrar um sem o outro. */
final readonly class CriarContaDeClienteService
{
    public function __construct(
        private Transacao $transacao,
        private ClienteRepository $clientes,
        private UsuarioRepository $usuarios,
        private ClockInterface $relogio,
    ) {
    }

    public function executar(ContaDeClienteDTO $dados): Cliente
    {
        return $this->transacao->executar(function () use ($dados) {
            $cliente = ClienteMapper::de($dados->cliente, $this->relogio->now());
            if ($this->clientes->existeComCpfOuEmail($cliente->cpf(), $cliente->email()) || $this->usuarios->porEmail($cliente->email()) !== null) {
                throw new Conflito('cliente_ja_cadastrado', 'Já existe um cadastro com este CPF ou e-mail.');
            }
            $this->clientes->adicionar($cliente);
            $this->usuarios->adicionar(Usuario::doCliente($cliente->id(), $cliente->nome(), $cliente->email(), $dados->senha));

            return $cliente;
        });
    }
}
