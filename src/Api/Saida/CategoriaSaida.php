<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Frota\Dominio\Categoria;

final class CategoriaSaida
{
    /** @return array<string, mixed> */
    public static function de(Categoria $categoria): array
    {
        $tarifa = $categoria->tarifa();

        return [
            'id' => $categoria->id(),
            'codigo' => $categoria->codigo(),
            'nome' => $categoria->nome(),
            'descricao' => $categoria->descricao(),
            'diariaCentavos' => $tarifa->diaria()->centavos(),
            'caucaoCentavos' => $tarifa->caucao()->centavos(),
            'kmLivrePorDia' => $tarifa->kmLivrePorDia(),
            'valorKmExcedenteCentavos' => $tarifa->valorKmExcedente()->centavos(),
            'ativa' => $categoria->ativa(),
        ];
    }
}
