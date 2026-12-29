<?php

declare(strict_types=1);

namespace Locadora\Locacao\Infra\Doctrine\Consulta;

use Doctrine\ORM\EntityManagerInterface;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDoPainel;

final readonly class ConsultaDoPainelDoctrine implements ConsultaDoPainel
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function resumo(\DateTimeImmutable $agora): array
    {
        $conexao = $this->em->getConnection();
        $hoje = $agora->setTimezone(new \DateTimeZone(date_default_timezone_get()))->setTime(0, 0);

        $locacoes = $conexao->fetchAssociative(<<<'SQL'
            SELECT
                COUNT(*) FILTER (WHERE status = 'reservada' AND periodo_inicio >= :hoje AND periodo_inicio < :amanha) AS retiradas_hoje,
                COUNT(*) FILTER (WHERE status = 'em_andamento' AND periodo_fim >= :hoje AND periodo_fim < :amanha) AS devolucoes_hoje,
                COUNT(*) FILTER (WHERE status = 'reservada' AND periodo_inicio < :agora) AS retiradas_atrasadas,
                COUNT(*) FILTER (WHERE status = 'em_andamento' AND periodo_fim < :agora) AS devolucoes_atrasadas,
                COUNT(*) FILTER (WHERE status = 'em_andamento') AS em_andamento
            FROM locacao
            SQL, ['hoje' => $hoje, 'amanha' => $hoje->modify('+1 day'), 'agora' => $agora], [
            'hoje' => 'datetimetz_immutable', 'amanha' => 'datetimetz_immutable', 'agora' => 'datetimetz_immutable',
        ]);
        $frota = $conexao->fetchAllKeyValue('SELECT status, COUNT(*) FROM veiculo GROUP BY status');

        return [
            'locacoes' => [
                'retiradasHoje' => (int) $locacoes['retiradas_hoje'],
                'devolucoesHoje' => (int) $locacoes['devolucoes_hoje'],
                'retiradasAtrasadas' => (int) $locacoes['retiradas_atrasadas'],
                'devolucoesAtrasadas' => (int) $locacoes['devolucoes_atrasadas'],
                'emAndamento' => (int) $locacoes['em_andamento'],
            ],
            'frota' => [
                'disponivel' => (int) ($frota['disponivel'] ?? 0),
                'alugado' => (int) ($frota['alugado'] ?? 0),
                'manutencao' => (int) ($frota['manutencao'] ?? 0),
            ],
        ];
    }
}
