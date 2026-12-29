<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

use Locadora\Compartilhado\Dominio\Identificador;
use Locadora\Compartilhado\Dominio\RegraViolada;

class Usuario
{
    private const SENHA_MINIMA = 10;
    private const SENHA_MAXIMA_BYTES = 72; // acima disso o bcrypt ignora o restante
    private const FALHAS_ATE_BLOQUEAR = 5;
    private const BLOQUEIO = '15 minutes';

    private string $id;
    private string $nome;
    private string $email;
    private string $senhaHash;
    private Perfil $perfil;
    /** Preenchido só no perfil cliente. */
    private ?string $clienteId;
    private bool $ativo = true;
    private int $falhasDeLogin = 0;
    private ?\DateTimeImmutable $bloqueadoAte = null;

    private function __construct(string $nome, string $email, string $senha, Perfil $perfil, ?string $clienteId)
    {
        $this->id = Identificador::novo();
        $this->nome = trim($nome);
        $this->email = self::normalizarEmail($email);
        $this->perfil = $perfil;
        $this->clienteId = $clienteId;
        $this->definirSenha($senha);
    }

    public static function daEquipe(string $nome, string $email, string $senha, Perfil $perfil): self
    {
        if ($perfil === Perfil::Cliente) {
            throw new RegraViolada('perfil_invalido', 'Contas de cliente são criadas pelo cadastro de cliente.');
        }

        return new self($nome, $email, $senha, $perfil, null);
    }

    public static function doCliente(string $clienteId, string $nome, string $email, string $senha): self
    {
        return new self($nome, $email, $senha, Perfil::Cliente, $clienteId);
    }

    /** Conta as falhas seguidas e bloqueia por um tempo, para conter tentativa e erro de senhas. */
    public function conferirSenha(string $senha, \DateTimeImmutable $agora): bool
    {
        if ($this->bloqueadoAte !== null && $agora < $this->bloqueadoAte) {
            throw new MuitasTentativas('muitas_tentativas', 'Muitas tentativas de acesso. Aguarde alguns minutos e tente de novo.');
        }
        if (!password_verify($senha, $this->senhaHash)) {
            if (++$this->falhasDeLogin >= self::FALHAS_ATE_BLOQUEAR) {
                $this->bloqueadoAte = $agora->modify('+'.self::BLOQUEIO);
                $this->falhasDeLogin = 0;
            }

            return false;
        }
        $this->falhasDeLogin = 0;
        $this->bloqueadoAte = null;

        return $this->ativo;
    }

    public function trocarSenha(string $atual, string $nova, \DateTimeImmutable $agora): bool
    {
        if (!$this->conferirSenha($atual, $agora)) {
            return false;
        }
        $this->definirSenha($nova);

        return true;
    }

    public function desativar(): void
    {
        $this->ativo = false;
    }

    private function definirSenha(string $senha): void
    {
        if (mb_strlen($senha) < self::SENHA_MINIMA || strlen($senha) > self::SENHA_MAXIMA_BYTES) {
            throw new RegraViolada('senha_invalida', sprintf('A senha precisa ter pelo menos %d caracteres e no máximo %d bytes.', self::SENHA_MINIMA, self::SENHA_MAXIMA_BYTES));
        }
        $this->senhaHash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function normalizarEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    public function id(): string
    {
        return $this->id;
    }

    public function nome(): string
    {
        return $this->nome;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function perfil(): Perfil
    {
        return $this->perfil;
    }

    public function clienteId(): ?string
    {
        return $this->clienteId;
    }

    public function ativo(): bool
    {
        return $this->ativo;
    }
}
