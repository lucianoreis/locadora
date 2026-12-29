<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao\DTO;

use Locadora\Clientes\Aplicacao\DTO\ClienteDTO;

final readonly class ContaDeClienteDTO
{
    public function __construct(public ClienteDTO $cliente, #[\SensitiveParameter] public string $senha)
    {
    }
}
