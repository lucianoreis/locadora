<?php

declare(strict_types=1);

namespace Locadora\Frota\Infra\Doctrine\Repositorio;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Frota\Dominio\Categoria;
use Locadora\Frota\Dominio\CategoriaRepository;

final readonly class CategoriaRepositoryDoctrine implements CategoriaRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Categoria $categoria): void
    {
        $this->em->persist($categoria);
    }

    public function obter(string $id): Categoria
    {
        return $this->em->find(Categoria::class, $id) ?? throw $this->naoEncontrada();
    }

    public function obterComTrava(string $id): Categoria
    {
        return $this->em->find(Categoria::class, $id, LockMode::PESSIMISTIC_WRITE) ?? throw $this->naoEncontrada();
    }

    public function porCodigo(string $codigo): ?Categoria
    {
        return $this->em->getRepository(Categoria::class)->findOneBy(['codigo' => Categoria::normalizarCodigo($codigo)]);
    }

    public function todas(bool $somenteAtivas = false): array
    {
        return $this->em->getRepository(Categoria::class)->findBy($somenteAtivas ? ['ativa' => true] : [], ['nome' => 'ASC']);
    }

    private function naoEncontrada(): NaoEncontrado
    {
        return new NaoEncontrado('categoria_nao_encontrada', 'Categoria não encontrada.');
    }
}
