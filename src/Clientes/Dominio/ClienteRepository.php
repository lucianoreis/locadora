<?php

declare(strict_types=1);

namespace Locadora\Clientes\Dominio;

interface ClienteRepository
{
    public function adicionar(Cliente $cliente): void;

    public function obter(string $id): Cliente;

    public function existeComCpfOuEmail(Cpf $cpf, string $email): bool;
}
