<?php

declare(strict_types=1);

namespace Locadora\Clientes;

use Locadora\Clientes\Aplicacao\Consulta\ConsultaDeClientes;
use Locadora\Clientes\Dominio\ClienteRepository;
use Locadora\Clientes\Infra\Doctrine\Consulta\ConsultaDeClientesDoctrine;
use Locadora\Clientes\Infra\Doctrine\Repositorio\ClienteRepositoryDoctrine;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => ['aliases' => [
                ClienteRepository::class => ClienteRepositoryDoctrine::class,
                ConsultaDeClientes::class => ConsultaDeClientesDoctrine::class,
            ]],
            'doctrine' => ['driver' => ['orm_default' => ['paths' => [
                __DIR__.'/Infra/Doctrine/Mapeamento' => 'Locadora\\Clientes\\Dominio',
            ]]]],
        ];
    }
}
