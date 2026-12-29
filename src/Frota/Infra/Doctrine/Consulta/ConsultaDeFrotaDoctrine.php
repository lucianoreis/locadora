<?php

declare(strict_types=1);

namespace Locadora\Frota\Infra\Doctrine\Consulta;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;
use Locadora\Frota\Aplicacao\Consulta\ConsultaDeFrota;

final readonly class ConsultaDeFrotaDoctrine implements ConsultaDeFrota
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function listar(Paginacao $paginacao, ?string $status = null, ?string $categoriaId = null, ?string $busca = null): Pagina
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->from('veiculo', 'v')
            ->join('v', 'categoria', 'c', 'c.id = v.categoria_id');
        if ($status !== null) {
            $qb->andWhere('v.status = :status')->setParameter('status', $status);
        }
        if ($categoriaId !== null) {
            $qb->andWhere('v.categoria_id = :categoria')->setParameter('categoria', $categoriaId);
        }
        if ($busca !== null) {
            $qb->andWhere('(v.placa ILIKE :busca OR v.modelo ILIKE :busca OR v.marca ILIKE :busca)')
                ->setParameter('busca', '%'.addcslashes($busca, '%_\\').'%');
        }

        $total = (int) (clone $qb)->select('COUNT(*)')->fetchOne();
        $itens = $qb
            ->select('v.id, v.placa, v.marca, v.modelo, v.ano, v.cor, v.quilometragem, v.status, v.categoria_id AS "categoriaId", c.nome AS "categoriaNome"')
            ->orderBy('v.modelo')->addOrderBy('v.placa')
            ->setFirstResult($paginacao->deslocamento())->setMaxResults($paginacao->porPagina)
            ->fetchAllAssociative();

        return new Pagina($itens, $total, $paginacao->pagina, $paginacao->porPagina);
    }
}
