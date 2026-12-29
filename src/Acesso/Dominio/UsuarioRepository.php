<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

interface UsuarioRepository
{
    public function adicionar(Usuario $usuario): void;

    public function obter(string $id): Usuario;

    /** Trava o registro, para que tentativas simultâneas de login sejam contadas uma a uma. */
    public function obterParaAlterar(string $id): Usuario;

    public function porEmail(string $email): ?Usuario;
}
