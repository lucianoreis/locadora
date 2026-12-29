<?php

declare(strict_types=1);

namespace Locadora\Frota;

use Locadora\Frota\Aplicacao\Consulta\ConsultaDeFrota;
use Locadora\Frota\Dominio\CategoriaRepository;
use Locadora\Frota\Dominio\VeiculoRepository;
use Locadora\Frota\Infra\Doctrine\Consulta\ConsultaDeFrotaDoctrine;
use Locadora\Frota\Infra\Doctrine\Repositorio\CategoriaRepositoryDoctrine;
use Locadora\Frota\Infra\Doctrine\Repositorio\VeiculoRepositoryDoctrine;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => ['aliases' => [
                CategoriaRepository::class => CategoriaRepositoryDoctrine::class,
                VeiculoRepository::class => VeiculoRepositoryDoctrine::class,
                ConsultaDeFrota::class => ConsultaDeFrotaDoctrine::class,
            ]],
            'doctrine' => ['driver' => ['orm_default' => ['paths' => [
                __DIR__.'/Infra/Doctrine/Mapeamento' => 'Locadora\\Frota\\Dominio',
            ]]]],
        ];
    }
}
