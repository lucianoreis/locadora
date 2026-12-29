<?php

declare(strict_types=1);

namespace Locadora\Acesso\Infra\Doctrine\Repositorio;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Acesso\Dominio\TokenDeAcesso;
use Locadora\Acesso\Dominio\TokenDeAcessoRepository;

final readonly class TokenDeAcessoRepositoryDoctrine implements TokenDeAcessoRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(TokenDeAcesso $token): void
    {
        $this->em->persist($token);
    }

    public function porSegredo(string $segredo): ?TokenDeAcesso
    {
        return $this->em->getRepository(TokenDeAcesso::class)->findOneBy(['hash' => TokenDeAcesso::hashDe($segredo)]);
    }

    public function remover(TokenDeAcesso $token): void
    {
        $this->em->remove($token);
    }

    public function removerDoUsuario(string $usuarioId): void
    {
        $this->em->createQuery('DELETE FROM '.TokenDeAcesso::class.' t WHERE t.usuarioId = :id')->execute(['id' => $usuarioId]);
    }

    public function removerExpirados(\DateTimeImmutable $agora): void
    {
        $this->em->createQuery('DELETE FROM '.TokenDeAcesso::class.' t WHERE t.expiraEm <= :agora')
            ->setParameter('agora', $agora, 'datetimetz_immutable')
            ->execute();
    }
}
