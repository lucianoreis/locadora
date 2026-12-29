<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao\DTO;

/** CPF, e-mail e nascimento identificam o cliente e não mudam por aqui. */
final readonly class AtualizacaoClienteDTO
{
    public function __construct(
        public string $nome,
        public string $telefone,
        public string $cnhNumero,
        public string $cnhCategoria,
        public \DateTimeImmutable $cnhValidade,
    ) {
    }
}
