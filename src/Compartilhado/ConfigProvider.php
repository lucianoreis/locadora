<?php

declare(strict_types=1);

namespace Locadora\Compartilhado;

use Doctrine\ORM\Mapping\UnderscoreNamingStrategy;
use Locadora\Compartilhado\Aplicacao\AutorAtual;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Infra\Doctrine\ChavesEstrangeiras;
use Locadora\Compartilhado\Infra\Doctrine\TransacaoDoctrine;
use Locadora\Compartilhado\Infra\RelogioDoSistema;
use Psr\Clock\ClockInterface;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    ClockInterface::class => RelogioDoSistema::class,
                    Transacao::class => TransacaoDoctrine::class,
                ],
                'invokables' => [
                    AutorAtual::class,
                    ChavesEstrangeiras::class,
                    RelogioDoSistema::class,
                    UnderscoreNamingStrategy::class,
                ],
            ],
            'doctrine' => ['driver' => ['orm_default' => ['paths' => [
                __DIR__.'/Infra/Doctrine/Mapeamento/Dominio' => 'Locadora\\Compartilhado\\Dominio',
                __DIR__.'/Infra/Doctrine/Mapeamento/Infra' => 'Locadora\\Compartilhado\\Infra\\Doctrine',
            ]]]],
        ];
    }
}
