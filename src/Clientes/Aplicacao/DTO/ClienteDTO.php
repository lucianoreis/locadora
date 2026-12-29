<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao\DTO;

final readonly class ClienteDTO
{
    public function __construct(
        public string $nome,
        public string $cpf,
        public string $email,
        public string $telefone,
        public \DateTimeImmutable $nascimento,
        public string $cnhNumero,
        public string $cnhCategoria,
        public \DateTimeImmutable $cnhValidade,
    ) {
    }
}
