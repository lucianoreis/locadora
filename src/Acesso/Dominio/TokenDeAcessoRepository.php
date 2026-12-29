<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

interface TokenDeAcessoRepository
{
    public function adicionar(TokenDeAcesso $token): void;

    public function porSegredo(string $segredo): ?TokenDeAcesso;

    public function remover(TokenDeAcesso $token): void;

    public function removerDoUsuario(string $usuarioId): void;

    public function removerExpirados(\DateTimeImmutable $agora): void;
}
