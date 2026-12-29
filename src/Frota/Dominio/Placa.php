<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

use Locadora\Compartilhado\Dominio\RegraViolada;

/** Placa brasileira, no padrão antigo (ABC1234) ou Mercosul (ABC1D23). */
final class Placa
{
    private string $valor;

    public function __construct(string $valor)
    {
        $this->valor = self::normalizar($valor);
        if (!preg_match('/^[A-Z]{3}\d[A-Z\d]\d{2}$/', $this->valor)) {
            throw new RegraViolada('placa_invalida', "A placa \"$valor\" não é válida.");
        }
    }

    public static function normalizar(string $valor): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $valor));
    }

    public function valor(): string
    {
        return $this->valor;
    }
}
