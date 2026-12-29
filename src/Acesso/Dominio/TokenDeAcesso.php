<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

use Locadora\Compartilhado\Dominio\Identificador;

/** Só o hash vai para o banco: quem lê a tabela não consegue usar os tokens. */
class TokenDeAcesso
{
    private const VALIDADE = '12 hours';

    private string $id;
    private string $hash;
    private string $usuarioId;
    private \DateTimeImmutable $criadoEm;
    private \DateTimeImmutable $expiraEm;

    public function __construct(string $segredo, string $usuarioId, \DateTimeImmutable $agora)
    {
        $this->id = Identificador::novo();
        $this->hash = self::hashDe($segredo);
        $this->usuarioId = $usuarioId;
        $this->criadoEm = $agora;
        $this->expiraEm = $agora->modify('+'.self::VALIDADE);
    }

    public static function gerarSegredo(): string
    {
        return bin2hex(random_bytes(32));
    }

    public static function hashDe(string $segredo): string
    {
        return hash('sha256', $segredo);
    }

    public function valido(\DateTimeImmutable $agora): bool
    {
        return $agora < $this->expiraEm;
    }

    public function usuarioId(): string
    {
        return $this->usuarioId;
    }

    public function expiraEm(): \DateTimeImmutable
    {
        return $this->expiraEm;
    }
}
