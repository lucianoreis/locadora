<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Compartilhado\Aplicacao\Paginacao;
use Ramsey\Uuid\Uuid;

/** Lê os filtros opcionais das listagens na query string. */
final readonly class Parametros
{
    /** @param array<string, mixed> $query */
    public function __construct(private array $query)
    {
    }

    public function paginacao(): Paginacao
    {
        return new Paginacao($this->inteiro('pagina', 1, 100_000), $this->inteiro('porPagina', 20, Paginacao::MAXIMO));
    }

    public function texto(string $nome): ?string
    {
        $valor = $this->query[$nome] ?? null;
        if ($valor !== null && !is_string($valor)) {
            throw new EntradaInvalida([$nome => 'Informe um texto.']);
        }
        $valor = trim((string) $valor);

        return $valor === '' ? null : $valor;
    }

    public function uuid(string $nome): ?string
    {
        $valor = $this->texto($nome);
        if ($valor !== null && !Uuid::isValid($valor)) {
            throw new EntradaInvalida([$nome => 'Informe um identificador válido.']);
        }

        return $valor;
    }

    /** @param class-string<\BackedEnum> $enum */
    public function opcao(string $nome, string $enum): ?string
    {
        $valor = $this->texto($nome);
        if ($valor !== null && $enum::tryFrom($valor) === null) {
            throw new EntradaInvalida([$nome => 'Use um destes valores: '.implode(', ', array_column($enum::cases(), 'value')).'.']);
        }

        return $valor;
    }

    private function inteiro(string $nome, int $padrao, int $maximo): int
    {
        $texto = $this->texto($nome);
        if ($texto === null) {
            return $padrao;
        }
        $valor = filter_var($texto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $maximo]]);
        if ($valor === false) {
            throw new EntradaInvalida([$nome => "Informe um número inteiro de 1 a $maximo."]);
        }

        return $valor;
    }
}
