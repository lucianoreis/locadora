<?php

declare(strict_types=1);

namespace Locadora\Api\Saida;

use Locadora\Locacao\Dominio\ItemDaFatura;
use Locadora\Locacao\Dominio\Locacao;
use Locadora\Locacao\Dominio\Pagamento;
use Locadora\Locacao\Dominio\TipoVistoria;
use Locadora\Locacao\Dominio\Vistoria;

final class LocacaoSaida
{
    /** @return array<string, mixed> */
    public static function de(Locacao $locacao): array
    {
        $tarifa = $locacao->tarifa();

        return [
            'id' => $locacao->id(),
            'codigo' => $locacao->codigo(),
            'status' => $locacao->status()->value,
            'clienteId' => $locacao->clienteId(),
            'categoriaId' => $locacao->categoriaId(),
            'veiculoId' => $locacao->veiculoId(),
            'retirada' => Json::dataHora($locacao->periodo()->inicio()),
            'devolucao' => Json::dataHora($locacao->periodo()->fim()),
            'reservadaEm' => Json::dataHora($locacao->reservadaEm()),
            'motivoCancelamento' => $locacao->motivoCancelamento(),
            'tarifa' => [
                'diariaCentavos' => $tarifa->diaria()->centavos(),
                'caucaoCentavos' => $tarifa->caucao()->centavos(),
                'kmLivrePorDia' => $tarifa->kmLivrePorDia(),
                'valorKmExcedenteCentavos' => $tarifa->valorKmExcedente()->centavos(),
            ],
            'itens' => array_map(static fn (ItemDaFatura $item) => [
                'tipo' => $item->tipo()->value,
                'descricao' => $item->descricao(),
                'quantidade' => $item->quantidade(),
                'valorUnitarioCentavos' => $item->valorUnitario()->centavos(),
                'totalCentavos' => $item->total()->centavos(),
            ], $locacao->itens()),
            'totalCentavos' => $locacao->total()->centavos(),
            'pagoCentavos' => $locacao->pago()->centavos(),
            'saldoCentavos' => $locacao->saldo()->centavos(),
            'pagamentos' => array_map(static fn (Pagamento $pagamento) => [
                'forma' => $pagamento->forma()->value,
                'valorCentavos' => $pagamento->valor()->centavos(),
                'registradoEm' => Json::dataHora($pagamento->registradoEm()),
            ], $locacao->pagamentos()),
            'vistorias' => [
                'retirada' => self::vistoria($locacao->vistoria(TipoVistoria::Retirada)),
                'devolucao' => self::vistoria($locacao->vistoria(TipoVistoria::Devolucao)),
            ],
        ];
    }

    /** @return array<string, mixed>|null */
    private static function vistoria(?Vistoria $vistoria): ?array
    {
        return $vistoria === null ? null : [
            'quilometragem' => $vistoria->quilometragem(),
            'combustivel' => $vistoria->combustivel(),
            'observacoes' => $vistoria->observacoes(),
            'realizadaEm' => Json::dataHora($vistoria->realizadaEm()),
        ];
    }
}
