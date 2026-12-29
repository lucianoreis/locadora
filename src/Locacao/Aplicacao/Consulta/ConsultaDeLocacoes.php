<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao\Consulta;

use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

interface ConsultaDeLocacoes
{
    public function listar(Paginacao $paginacao, ?string $status = null, ?string $clienteId = null, ?string $busca = null): Pagina;

    /** @return list<array<string, mixed>> */
    public function historico(string $locacaoId): array;
}
