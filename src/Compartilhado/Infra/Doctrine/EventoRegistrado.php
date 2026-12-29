<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Infra\Doctrine;

use Locadora\Compartilhado\Dominio\EventoDeDominio;

/**
 * Histórico dos eventos, gravado na mesma transação da mudança.
 * Serve de trilha de auditoria e de ponto de partida para um outbox (e-mail, webhook, fila).
 */
class EventoRegistrado
{
    private ?int $id = null;
    private string $agregadoId;
    private string $tipo;
    private string $descricao;
    /** @var array<string, mixed> */
    private array $dados;
    private \DateTimeImmutable $ocorridoEm;
    /** E-mail de quem estava autenticado; null para processos do sistema. */
    private ?string $autor;

    public function __construct(EventoDeDominio $evento, ?string $autor)
    {
        $dados = get_object_vars($evento);
        unset($dados['agregadoId'], $dados['ocorridoEm']);

        $this->agregadoId = $evento->agregadoId;
        $this->tipo = (new \ReflectionClass($evento))->getShortName();
        $this->descricao = mb_substr($evento->descricao(), 0, 255);
        $this->dados = $dados;
        $this->ocorridoEm = $evento->ocorridoEm;
        $this->autor = $autor;
    }
}
