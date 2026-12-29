<?php

declare(strict_types=1);

namespace Locadora\Acesso;

use Locadora\Acesso\Aplicacao\Consulta\ConsultaDeUsuarios;
use Locadora\Acesso\Dominio\TokenDeAcessoRepository;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Acesso\Infra\Doctrine\Consulta\ConsultaDeUsuariosDoctrine;
use Locadora\Acesso\Infra\Doctrine\Repositorio\TokenDeAcessoRepositoryDoctrine;
use Locadora\Acesso\Infra\Doctrine\Repositorio\UsuarioRepositoryDoctrine;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => ['aliases' => [
                UsuarioRepository::class => UsuarioRepositoryDoctrine::class,
                TokenDeAcessoRepository::class => TokenDeAcessoRepositoryDoctrine::class,
                ConsultaDeUsuarios::class => ConsultaDeUsuariosDoctrine::class,
            ]],
            'doctrine' => ['driver' => ['orm_default' => ['paths' => [
                __DIR__.'/Infra/Doctrine/Mapeamento' => 'Locadora\\Acesso\\Dominio',
            ]]]],
        ];
    }
}
