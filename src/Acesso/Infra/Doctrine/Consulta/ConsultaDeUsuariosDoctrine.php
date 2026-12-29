<?php

declare(strict_types=1);

namespace Locadora\Acesso\Infra\Doctrine\Consulta;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Acesso\Aplicacao\Consulta\ConsultaDeUsuarios;
use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

final readonly class ConsultaDeUsuariosDoctrine implements ConsultaDeUsuarios
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function listar(Paginacao $paginacao, ?string $perfil = null): Pagina
    {
        $qb = $this->em->getConnection()->createQueryBuilder()->from('usuario', 'u');
        if ($perfil !== null) {
            $qb->andWhere('u.perfil = :perfil')->setParameter('perfil', $perfil);
        }

        $total = (int) (clone $qb)->select('COUNT(*)')->fetchOne();
        $itens = $qb
            ->select('u.id, u.nome, u.email, u.perfil, u.ativo, u.cliente_id AS "clienteId"')
            ->orderBy('u.nome')->addOrderBy('u.id')
            ->setFirstResult($paginacao->deslocamento())->setMaxResults($paginacao->porPagina)
            ->fetchAllAssociative();

        return new Pagina($itens, $total, $paginacao->pagina, $paginacao->porPagina);
    }
}
