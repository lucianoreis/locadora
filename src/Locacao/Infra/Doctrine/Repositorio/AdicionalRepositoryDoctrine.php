<?php

declare(strict_types=1);

namespace Locadora\Locacao\Infra\Doctrine\Repositorio;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Locacao\Dominio\Adicional;
use Locadora\Locacao\Dominio\AdicionalRepository;

final readonly class AdicionalRepositoryDoctrine implements AdicionalRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Adicional $adicional): void
    {
        $this->em->persist($adicional);
    }

    public function obter(string $id): Adicional
    {
        return $this->em->find(Adicional::class, $id) ?? throw new NaoEncontrado('adicional_nao_encontrado', 'Adicional não encontrado.');
    }

    public function porCodigo(string $codigo): ?Adicional
    {
        return $this->em->getRepository(Adicional::class)->findOneBy(['codigo' => Adicional::normalizarCodigo($codigo)]);
    }

    public function todos(bool $somenteAtivos = false): array
    {
        return $this->em->getRepository(Adicional::class)->findBy($somenteAtivos ? ['ativo' => true] : [], ['nome' => 'ASC']);
    }
}
