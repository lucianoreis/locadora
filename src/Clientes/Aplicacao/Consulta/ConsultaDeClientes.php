<?php

declare(strict_types=1);

namespace Locadora\Clientes\Aplicacao\Consulta;

use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

interface ConsultaDeClientes
{
    public function listar(Paginacao $paginacao, ?string $busca = null): Pagina;
}
