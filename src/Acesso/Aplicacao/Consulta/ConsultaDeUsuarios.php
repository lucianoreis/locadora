<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao\Consulta;

use Locadora\Compartilhado\Aplicacao\Pagina;
use Locadora\Compartilhado\Aplicacao\Paginacao;

interface ConsultaDeUsuarios
{
    public function listar(Paginacao $paginacao, ?string $perfil = null): Pagina;
}
