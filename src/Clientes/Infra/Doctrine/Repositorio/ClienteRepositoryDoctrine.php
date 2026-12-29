<?php

declare(strict_types=1);

namespace Locadora\Clientes\Infra\Doctrine\Repositorio;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Clientes\Dominio\Cliente;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Clientes\Dominio\Cpf;
use Locadora\Compartilhado\Dominio\NaoEncontrado;

final readonly class ClienteRepositoryDoctrine implements ClienteRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Cliente $cliente): void
    {
        $this->em->persist($cliente);
    }

    public function obter(string $id): Cliente
    {
        return $this->em->find(Cliente::class, $id) ?? throw new NaoEncontrado('cliente_nao_encontrado', 'Cliente não encontrado.');
    }

    public function existeComCpfOuEmail(Cpf $cpf, string $email): bool
    {
        $repositorio = $this->em->getRepository(Cliente::class);

        return $repositorio->count(['cpf.numero' => $cpf->numero()]) > 0
            || $repositorio->count(['email' => Cliente::normalizarEmail($email)]) > 0;
    }
}
