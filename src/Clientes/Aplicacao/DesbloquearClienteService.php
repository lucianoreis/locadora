<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao;

use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;

final readonly class DesbloquearClienteService
{
    public function __construct(private Transacao $transacao, private ClienteRepository $clientes)
    {
    }

    public function executar(string $id): Cliente
    {
        return $this->transacao->executar(function () use ($id) {
            $cliente = $this->clientes->obter($id);
            $cliente->desbloquear();

            return $cliente;
        });
    }
}
