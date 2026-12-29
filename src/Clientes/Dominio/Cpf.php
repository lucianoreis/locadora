<?php

declare(strict_types=1);

namespace Locadora\Clientes\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;

final class Cpf
{
    private string $numero;

    public function __construct(string $numero)
    {
        $this->numero = (string) preg_replace('/\D/', '', $numero);
        if (!self::valido($this->numero)) {
            throw new RegraViolada('cpf_invalido', 'O CPF informado não é válido.');
        }
    }

    private static function valido(string $cpf): bool
    {
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }
        foreach ([9, 10] as $posicao) {
            $soma = 0;
            for ($i = 0; $i < $posicao; ++$i) {
                $soma += (int) $cpf[$i] * ($posicao + 1 - $i);
            }
            if ((int) $cpf[$posicao] !== ($soma * 10 % 11) % 10) {
                return false;
            }
        }

        return true;
    }

    public function numero(): string
    {
        return $this->numero;
    }

    public function formatado(): string
    {
        return vsprintf('%s.%s.%s-%s', [...str_split(substr($this->numero, 0, 9), 3), substr($this->numero, 9)]);
    }
}
