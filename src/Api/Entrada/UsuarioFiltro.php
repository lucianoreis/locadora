<?php

declare(strict_types=1);

namespace Locadora\Api\Entrada;

use Locadora\Acesso\Aplicacao\DTO\UsuarioDTO;
use Locadora\Acesso\Dominio\Perfil;

final class UsuarioFiltro extends Filtro
{
    protected function campos(): void
    {
        $this->texto('nome', 120);
        $this->email('email');
        $this->texto('senha', 72);
        $this->opcao('perfil', Perfil::class);
    }

    public function paraDTO(mixed $corpo): UsuarioDTO
    {
        $d = $this->validar($corpo);

        return new UsuarioDTO($d['nome'], $d['email'], $d['senha'], $d['perfil']);
    }
}
