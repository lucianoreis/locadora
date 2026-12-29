<?php

declare(strict_types=1);

namespace Locadora\Locacao\Infra\Doctrine\Repositorio;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Dominio\NaoEncontrado;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\StatusLocacao;

final readonly class LocacaoRepositoryDoctrine implements LocacaoRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function adicionar(Locacao $locacao): void
    {
        $this->em->persist($locacao);
    }

    public function obter(string $id): Locacao
    {
        return $this->em->find(Locacao::class, $id) ?? throw $this->naoEncontrada();
    }

    public function obterParaAlterar(string $id): Locacao
    {
        return $this->em->find(Locacao::class, $id, LockMode::PESSIMISTIC_WRITE) ?? throw $this->naoEncontrada();
    }

    public function periodosOcupados(string $categoriaId, Periodo $alvo, \DateTimeImmutable $agora): array
    {
        $linhas = $this->em->getConnection()->fetchAllAssociative(<<<'SQL'
            SELECT o.inicio, o.fim FROM (
                SELECT periodo_inicio AS inicio, periodo_fim AS fim
                FROM locacao WHERE categoria_id = :categoria AND status = :reservada
                UNION ALL
                SELECT LEAST(periodo_inicio, :agora), GREATEST(periodo_fim, :agora)
                FROM locacao WHERE categoria_id = :categoria AND status = :em_andamento
            ) o
            WHERE o.inicio < :fim AND o.fim > :inicio
            SQL, [
            'categoria' => $categoriaId,
            'reservada' => StatusLocacao::Reservada->value,
            'em_andamento' => StatusLocacao::EmAndamento->value,
            'agora' => $agora,
            'inicio' => $alvo->inicio(),
            'fim' => $alvo->fim(),
        ], ['agora' => 'datetimetz_immutable', 'inicio' => 'datetimetz_immutable', 'fim' => 'datetimetz_immutable']);

        return array_map(
            static fn (array $l) => new Periodo(new \DateTimeImmutable($l['inicio']), new \DateTimeImmutable($l['fim'])),
            $linhas,
        );
    }

    private function naoEncontrada(): NaoEncontrado
    {
        return new NaoEncontrado('locacao_nao_encontrada', 'Locação não encontrada.');
    }
}
