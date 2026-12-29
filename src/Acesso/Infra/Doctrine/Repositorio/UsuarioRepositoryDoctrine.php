<?php

declare(strict_types=1);

namespace Locadora\Acesso\Infra\Doctrine\Repositorio;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Locadora\Acesso\Dominio\Usuario;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Compartilhado\Dominio\NaoEncontrado;

final readonly class UsuarioRepositoryDoctrine implements UsuarioRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Usuario $usuario): void
    {
        $this->em->persist($usuario);
    }

    public function obter(string $id): Usuario
    {
        return $this->em->find(Usuario::class, $id) ?? throw $this->naoEncontrado();
    }

    public function obterParaAlterar(string $id): Usuario
    {
        return $this->em->find(Usuario::class, $id, LockMode::PESSIMISTIC_WRITE) ?? throw $this->naoEncontrado();
    }

    public function porEmail(string $email): ?Usuario
    {
        return $this->em->getRepository(Usuario::class)->findOneBy(['email' => Usuario::normalizarEmail($email)]);
    }

    private function naoEncontrado(): NaoEncontrado
    {
        return new NaoEncontrado('usuario_nao_encontrado', 'Usuário não encontrado.');
    }
}
