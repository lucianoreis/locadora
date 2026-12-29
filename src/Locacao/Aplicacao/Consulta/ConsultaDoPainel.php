<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\Consulta;

interface ConsultaDoPainel
{
    /** @return array<string, mixed> */
    public function resumo(\DateTimeImmutable $agora): array;
}
