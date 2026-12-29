<?php

declare(strict_types=1);

namespace Locadora\Clientes\Infra\Doctrine\Consulta;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Clientes\Aplicacao\Consulta\ConsultaDeClientes;
use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

final readonly class ConsultaDeClientesDoctrine implements ConsultaDeClientes
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function listar(Paginacao $paginacao, ?string $busca = null): Pagina
    {
        $qb = $this->em->getConnection()->createQueryBuilder()->from('cliente', 'c');
        if ($busca !== null) {
            $qb->andWhere('(c.nome ILIKE :busca OR c.email ILIKE :busca OR c.cpf = :cpf)')
                ->setParameter('busca', '%'.addcslashes($busca, '%_\\').'%')
                ->setParameter('cpf', (string) preg_replace('/\D/', '', $busca));
        }

        $total = (int) (clone $qb)->select('COUNT(*)')->fetchOne();
        $itens = $qb
            ->select('c.id, c.nome, c.cpf, c.email, c.telefone, (c.motivo_bloqueio IS NOT NULL) AS bloqueado')
            ->orderBy('c.nome')->addOrderBy('c.id')
            ->setFirstResult($paginacao->deslocamento())->setMaxResults($paginacao->porPagina)
            ->fetchAllAssociative();

        return new Pagina($itens, $total, $paginacao->pagina, $paginacao->porPagina);
    }
}
