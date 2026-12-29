<?php

declare(strict_types=1);

namespace Locadora\Clientes\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;

final class Cnh
{
    private string $numero;
    private string $categoria;
    private \DateTimeImmutable $validade;

    public function __construct(string $numero, string $categoria, \DateTimeImmutable $validade)
    {
        $this->numero = (string) preg_replace('/\D/', '', $numero);
        $this->categoria = strtoupper(trim($categoria));
        $this->validade = $validade->setTime(0, 0);

        if (strlen($this->numero) !== 11) {
            throw new RegraViolada('cnh_invalida', 'O número da CNH precisa ter 11 dígitos.');
        }
        if (!in_array($this->categoria, ['A', 'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE'], true)) {
            throw new RegraViolada('cnh_invalida', 'A categoria da CNH não é válida.');
        }
    }

    public function habilitaAutomovel(): bool
    {
        return $this->categoria !== 'A';
    }

    /** Vale até o fim do dia do vencimento. */
    public function validaEm(\DateTimeImmutable $data): bool
    {
        return $data->format('Y-m-d') <= $this->validade->format('Y-m-d');
    }

    public function numero(): string
    {
        return $this->numero;
    }

    public function categoria(): string
    {
        return $this->categoria;
    }

    public function validade(): \DateTimeImmutable
    {
        return $this->validade;
    }
}
