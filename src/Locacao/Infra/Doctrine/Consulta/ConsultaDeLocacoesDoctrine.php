<?php

declare(strict_types=1);

namespace Locadora\Locacao\Infra\Doctrine\Consulta;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;
use Locadora\Compartilhado\Infra\Doctrine\Data;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDeLocacoes;

final readonly class ConsultaDeLocacoesDoctrine implements ConsultaDeLocacoes
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function listar(Paginacao $paginacao, ?string $status = null, ?string $clienteId = null, ?string $busca = null): Pagina
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->from('locacao', 'l')
            ->join('l', 'cliente', 'c', 'c.id = l.cliente_id')
            ->join('l', 'categoria', 'g', 'g.id = l.categoria_id')
            ->leftJoin('l', 'veiculo', 'v', 'v.id = l.veiculo_id');
        if ($status !== null) {
            $qb->andWhere('l.status = :status')->setParameter('status', $status);
        }
        if ($clienteId !== null) {
            $qb->andWhere('l.cliente_id = :cliente')->setParameter('cliente', $clienteId);
        }
        if ($busca !== null) {
            $qb->andWhere('(l.codigo = UPPER(:exato) OR v.placa = UPPER(:exato) OR c.nome ILIKE :busca)')
                ->setParameter('exato', $busca)
                ->setParameter('busca', '%'.addcslashes($busca, '%_\\').'%');
        }

        $total = (int) (clone $qb)->select('COUNT(*)')->fetchOne();
        $itens = $qb
            ->select(
                'l.id, l.codigo, l.status, l.cliente_id AS "clienteId", c.nome AS "clienteNome"',
                'g.nome AS "categoriaNome", v.placa, l.periodo_inicio AS retirada, l.periodo_fim AS devolucao',
                '(SELECT COALESCE(SUM(i.quantidade::bigint * i.valor_unitario_centavos), 0) FROM locacao_item i WHERE i.locacao_id = l.id) AS "totalCentavos"',
                '(SELECT COALESCE(SUM(p.valor_centavos), 0) FROM locacao_pagamento p WHERE p.locacao_id = l.id) AS "pagoCentavos"',
            )
            ->orderBy('l.periodo_inicio', 'DESC')->addOrderBy('l.id')
            ->setFirstResult($paginacao->deslocamento())->setMaxResults($paginacao->porPagina)
            ->fetchAllAssociative();

        return new Pagina(array_map(static fn (array $l) => [
            ...$l,
            'retirada' => Data::iso($l['retirada']),
            'devolucao' => Data::iso($l['devolucao']),
            'totalCentavos' => (int) $l['totalCentavos'],
            'pagoCentavos' => (int) $l['pagoCentavos'],
        ], $itens), $total, $paginacao->pagina, $paginacao->porPagina);
    }

    public function historico(string $locacaoId): array
    {
        $linhas = $this->em->getConnection()->fetchAllAssociative(
            'SELECT tipo, descricao, autor, ocorrido_em AS "ocorridoEm" FROM evento_dominio WHERE agregado_id = :id ORDER BY id',
            ['id' => $locacaoId],
        );

        return array_map(static fn (array $l) => [...$l, 'ocorridoEm' => Data::iso($l['ocorridoEm'])], $linhas);
    }
}
