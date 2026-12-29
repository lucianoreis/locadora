<?php

declare(strict_types=1);

namespace Locadora\Clientes\Dominio;

use Locadora\Compartilhado\Dominio\Identificador;
use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Compartilhado\Dominio\RegraViolada;

class Cliente
{
    public const IDADE_MINIMA = 21;

    private string $id;
    private string $nome;
    private Cpf $cpf;
    private string $email;
    private string $telefone;
    private \DateTimeImmutable $nascimento;
    private Cnh $cnh;
    private ?string $motivoBloqueio = null;
    private \DateTimeImmutable $cadastradoEm;

    public function __construct(
        string $nome,
        Cpf $cpf,
        string $email,
        string $telefone,
        \DateTimeImmutable $nascimento,
        Cnh $cnh,
        \DateTimeImmutable $agora,
    ) {
        $this->id = Identificador::novo();
        $this->cpf = $cpf;
        $this->email = self::normalizarEmail($email);
        $this->nascimento = $nascimento->setTime(0, 0);
        $this->cadastradoEm = $agora;
        $this->atualizar($nome, $telefone, $cnh);
    }

    public function atualizar(string $nome, string $telefone, Cnh $cnh): void
    {
        $this->nome = trim($nome);
        $this->telefone = trim($telefone);
        $this->cnh = $cnh;
    }

    public function bloquear(string $motivo): void
    {
        if (trim($motivo) === '') {
            throw new RegraViolada('motivo_obrigatorio', 'Informe o motivo do bloqueio.');
        }
        $this->motivoBloqueio = trim($motivo);
    }

    public function desbloquear(): void
    {
        $this->motivoBloqueio = null;
    }

    /** Vale na reserva e de novo na retirada: entre uma e outra a situação pode mudar. */
    public function garantirAptoPara(Periodo $periodo): void
    {
        if ($this->bloqueado()) {
            // O motivo é interno: não vai para a mensagem, que o próprio cliente pode ver.
            throw new RegraViolada('cliente_bloqueado', 'Este cadastro não pode fazer locações no momento. Fale com a loja.');
        }
        if ($this->idadeEm($periodo->inicio()) < self::IDADE_MINIMA) {
            throw new RegraViolada('idade_minima', sprintf('O condutor precisa ter pelo menos %d anos na retirada.', self::IDADE_MINIMA));
        }
        if (!$this->cnh->habilitaAutomovel()) {
            throw new RegraViolada('cnh_categoria', 'A CNH do condutor não habilita dirigir automóveis.');
        }
        if (!$this->cnh->validaEm($periodo->fim())) {
            throw new RegraViolada('cnh_vencida', 'A CNH precisa estar válida até o fim da locação.');
        }
    }

    private function idadeEm(\DateTimeImmutable $data): int
    {
        // Compara datas de calendário, sem fuso no meio.
        return intdiv((int) $data->format('Ymd') - (int) $this->nascimento->format('Ymd'), 10000);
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

    public function cpf(): Cpf
    {
        return $this->cpf;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function telefone(): string
    {
        return $this->telefone;
    }

    public function nascimento(): \DateTimeImmutable
    {
        return $this->nascimento;
    }

    public function cnh(): Cnh
    {
        return $this->cnh;
    }

    public function bloqueado(): bool
    {
        return $this->motivoBloqueio !== null;
    }

    public function motivoBloqueio(): ?string
    {
        return $this->motivoBloqueio;
    }

    public function cadastradoEm(): \DateTimeImmutable
    {
        return $this->cadastradoEm;
    }
}
