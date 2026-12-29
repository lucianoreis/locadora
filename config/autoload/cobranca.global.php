<?php

declare(strict_types=1);

// Regras comerciais da loja. Ver Locadora\Locacao\Dominio\PoliticaDeCobranca.
return [
    'cobranca' => [
        'tolerancia_minutos' => 60,
        'acrescimo_atraso_percentual' => 20,
        'oitavo_de_tanque_centavos' => 6000,
        'cancelamento_gratis_horas' => 48,
    ],
];
