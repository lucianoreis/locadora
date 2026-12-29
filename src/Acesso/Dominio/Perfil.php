<?php

declare(strict_types=1);

namespace Locadora\Acesso\Dominio;

enum Perfil: string
{
    case Cliente = 'cliente';
    case Operador = 'operador';
    case Admin = 'admin';
}
