<?php

declare(strict_types=1);

namespace Locadora\Frota\Aplicacao\Consulta;

use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

interface ConsultaDeFrota
{
    public function listar(Paginacao $paginacao, ?string $status = null, ?string $categoriaId = null, ?string $busca = null): Pagina;
}
