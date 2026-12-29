<?php

declare(strict_types=1);

namespace Locadora\Locacao\Infra\Factory;

use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Container\ContainerInterface;

final class PoliticaDeCobrancaFactory
{
    public function __invoke(ContainerInterface $container): PoliticaDeCobranca
    {
        $config = $container->get('config')['cobranca'];

        return new PoliticaDeCobranca(
            toleranciaMinutos: $config['tolerancia_minutos'],
            acrescimoAtrasoPercentual: $config['acrescimo_atraso_percentual'],
            oitavoDeTanqueCentavos: $config['oitavo_de_tanque_centavos'],
            cancelamentoGratisHoras: $config['cancelamento_gratis_horas'],
        );
    }
}
