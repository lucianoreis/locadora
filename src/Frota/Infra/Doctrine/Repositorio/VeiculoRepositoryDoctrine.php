<?php

declare(strict_types=1);

namespace Locadora\Frota\Infra\Doctrine\Repositorio;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Frota\Dominio\Placa;
use Locadora\Frota\Dominio\StatusVeiculo;
use Locadora\Frota\Dominio\Veiculo;
use Locadora\Frota\Dominio\VeiculoRepository;

final readonly class VeiculoRepositoryDoctrine implements VeiculoRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Veiculo $veiculo): void
    {
        $this->em->persist($veiculo);
    }

    public function obter(string $id): Veiculo
    {
        return $this->em->find(Veiculo::class, $id) ?? throw $this->naoEncontrado();
    }

    public function obterParaAlterar(string $id): Veiculo
    {
        return $this->em->find(Veiculo::class, $id, LockMode::PESSIMISTIC_WRITE) ?? throw $this->naoEncontrado();
    }

    public function porPlaca(Placa $placa): ?Veiculo
    {
        return $this->em->getRepository(Veiculo::class)->findOneBy(['placa.valor' => $placa->valor()]);
    }

    public function emOperacao(string $categoriaId): int
    {
        return $this->em->getRepository(Veiculo::class)->count([
            'categoriaId' => $categoriaId,
            'status' => [StatusVeiculo::Disponivel, StatusVeiculo::Alugado],
        ]);
    }

    private function naoEncontrado(): NaoEncontrado
    {
        return new NaoEncontrado('veiculo_nao_encontrado', 'Veículo não encontrado.');
    }
}
