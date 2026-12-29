<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Infra\Doctrine;

use Doctrine\DBAL\Exception\DeadlockException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Locadora\Compartilhado\Aplicacao\AutorAtual;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\AgregadoRaiz;
use Locadora\Compartilhado\Dominio\Conflito;

final readonly class TransacaoDoctrine implements Transacao
{
    public function __construct(private EntityManagerInterface $em, private AutorAtual $autor)
    {
    }

    public function executar(callable $operacao): mixed
    {
        try {
            return $this->em->wrapInTransaction(function () use ($operacao) {
                $resultado = $operacao();
                $this->em->flush();
                $this->gravarEventos();

                return $resultado; // o wrapInTransaction faz o flush dos eventos e o commit
            });
        } catch (UniqueConstraintViolationException|DeadlockException $e) {
            // As checagens amigáveis ficam nos services; o banco é a última palavra em corridas.
            throw new Conflito('conflito', 'Outra operação alterou estes dados ao mesmo tempo. Atualize e tente de novo.', $e);
        }
    }

    private function gravarEventos(): void
    {
        foreach ($this->em->getUnitOfWork()->getIdentityMap() as $entidades) {
            foreach ($entidades as $entidade) {
                if (!$entidade instanceof AgregadoRaiz) {
                    continue;
                }
                foreach ($entidade->liberarEventos() as $evento) {
                    $this->em->persist(new EventoRegistrado($evento, $this->autor->email()));
                }
            }
        }
    }
}
