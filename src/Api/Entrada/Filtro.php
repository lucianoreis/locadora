<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Laminas\InputFilter\InputFilter;
use Laminas\Validator\Callback;
use Laminas\Validator\NotEmpty;
use Ramsey\Uuid\Uuid;

/**
 * Base dos filtros de entrada. Confere só formato e obrigatoriedade; regra de negócio é do domínio.
 * Os tipos são estritos: em JSON, 10 é número e "10" é texto.
 */
abstract class Filtro extends InputFilter
{
    protected const CENTAVOS_MAXIMO = 100_000_000; // R$ 1 milhão

    /** @var array<string, Filtro> campos que são listas de objetos */
    private array $listas = [];

    public function __construct()
    {
        $this->campos();
    }

    abstract protected function campos(): void;

    /**
     * @return array<string, mixed>
     *
     * @throws EntradaInvalida
     */
    public function validar(mixed $corpo): array
    {
        $corpo = is_array($corpo) ? $corpo : [];
        $erros = [];
        if (!$this->setData($corpo)->isValid()) {
            foreach ($this->getMessages() as $campo => $mensagens) {
                $erros[$campo] = (string) reset($mensagens);
            }
        }
        $valores = $this->getValues();

        foreach ($this->listas as $campo => $filtro) {
            if (isset($erros[$campo])) {
                continue;
            }
            $itens = [];
            foreach ($valores[$campo] ?? [] as $i => $item) {
                try {
                    $itens[] = $filtro->validar($item);
                } catch (EntradaInvalida $e) {
                    foreach ($e->campos as $sub => $mensagem) {
                        $erros["$campo.$i.$sub"] = $mensagem;
                    }
                }
            }
            $valores[$campo] = $itens;
        }
        if ($erros !== []) {
            throw new EntradaInvalida($erros);
        }

        return $valores;
    }

    protected function texto(string $campo, int $maximo, bool $obrigatorio = true): void
    {
        $this->regra($campo, $obrigatorio, static fn (mixed $v) => is_string($v) && mb_strlen($v) <= $maximo, "Informe um texto de até $maximo caracteres.");
    }

    protected function inteiro(string $campo, int $minimo, int $maximo, bool $obrigatorio = true): void
    {
        $this->regra($campo, $obrigatorio, static fn (mixed $v) => is_int($v) && $v >= $minimo && $v <= $maximo, "Informe um número inteiro de $minimo a $maximo.");
    }

    protected function booleano(string $campo): void
    {
        $this->regra($campo, false, static fn (mixed $v) => is_bool($v), 'Informe true ou false.');
    }

    protected function email(string $campo): void
    {
        $this->regra($campo, true, static fn (mixed $v) => is_string($v) && strlen($v) <= 180 && filter_var(trim($v), FILTER_VALIDATE_EMAIL) !== false, 'Informe um e-mail válido.');
    }

    protected function uuid(string $campo): void
    {
        $this->regra($campo, true, static fn (mixed $v) => is_string($v) && Uuid::isValid($v), 'Informe um identificador válido.');
    }

    protected function data(string $campo): void
    {
        $this->regra($campo, true, static fn (mixed $v) => is_string($v) && self::ehData($v), 'Informe a data no formato AAAA-MM-DD.');
    }

    protected function instante(string $campo): void
    {
        $this->regra($campo, true, static fn (mixed $v) => is_string($v) && self::ehDataHora($v), 'Informe data e hora em ISO 8601, como 2027-01-15T10:00:00-04:00.');
    }

    /** @param class-string<\BackedEnum> $enum */
    protected function opcao(string $campo, string $enum): void
    {
        $opcoes = array_column($enum::cases(), 'value');
        $this->regra($campo, true, static fn (mixed $v) => in_array($v, $opcoes, true), 'Use um destes valores: '.implode(', ', $opcoes).'.');
    }

    protected function lista(string $campo, self $itens, int $maximo): void
    {
        $this->regra($campo, false, static fn (mixed $v) => is_array($v) && array_is_list($v) && count($v) <= $maximo, "Informe uma lista de até $maximo itens.");
        $this->listas[$campo] = $itens;
    }

    /** @param callable(mixed): bool $valida */
    private function regra(string $campo, bool $obrigatorio, callable $valida, string $mensagem): void
    {
        // Declarado sempre: sem ele, o Laminas usa o próprio NotEmpty, que recusa false.
        $vazios = $obrigatorio ? NotEmpty::NULL | NotEmpty::STRING | NotEmpty::SPACE : NotEmpty::NULL;
        $validadores = [
            ['name' => NotEmpty::class, 'break_chain_on_failure' => true, 'options' => ['type' => $vazios, 'message' => 'Campo obrigatório.']],
            ['name' => Callback::class, 'options' => ['callback' => $valida, 'message' => $mensagem]],
        ];
        $this->add(['name' => $campo, 'required' => $obrigatorio, 'validators' => $validadores]);
    }

    public static function dataHora(string $valor): \DateTimeImmutable
    {
        return (new \DateTimeImmutable($valor))->setTimezone(new \DateTimeZone(date_default_timezone_get()));
    }

    /** Só ISO: "10/01/2027" seria lido pelo PHP como 1º de outubro. */
    private static function ehData(string $valor): bool
    {
        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $valor, $p) === 1 && checkdate((int) $p[2], (int) $p[3], (int) $p[1]);
    }

    private static function ehDataHora(string $valor): bool
    {
        return preg_match('/^(\d{4}-\d{2}-\d{2})T([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?(Z|[+-](0\d|1[0-4]):[0-5]\d)?$/D', $valor, $p) === 1 && self::ehData($p[1]);
    }
}
