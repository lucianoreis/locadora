<?php

declare(strict_types=1);

namespace Locadora\Locacao;

use Locadora\Locacao\Aplicacao\Consulta\ConsultaDeLocacoes;
use Locadora\Locacao\Aplicacao\Consulta\ConsultaDoPainel;
use Locadora\Locacao\Dominio\AdicionalRepository;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Locadora\Locacao\Infra\Doctrine\Consulta\ConsultaDeLocacoesDoctrine;
use Locadora\Locacao\Infra\Doctrine\Consulta\ConsultaDoPainelDoctrine;
use Locadora\Locacao\Infra\Doctrine\Repositorio\AdicionalRepositoryDoctrine;
use Locadora\Locacao\Infra\Doctrine\Repositorio\LocacaoRepositoryDoctrine;
use Locadora\Locacao\Infra\Factory\PoliticaDeCobrancaFactory;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    LocacaoRepository::class => LocacaoRepositoryDoctrine::class,
                    AdicionalRepository::class => AdicionalRepositoryDoctrine::class,
                    ConsultaDeLocacoes::class => ConsultaDeLocacoesDoctrine::class,
                    ConsultaDoPainel::class => ConsultaDoPainelDoctrine::class,
                ],
                'factories' => [
                    PoliticaDeCobranca::class => PoliticaDeCobrancaFactory::class,
                ],
            ],
            'doctrine' => ['driver' => ['orm_default' => ['paths' => [
                __DIR__.'/Infra/Doctrine/Mapeamento' => 'Locadora\\Locacao\\Dominio',
            ]]]],
        ];
    }
}
