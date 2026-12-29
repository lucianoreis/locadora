<?php

declare(strict_types=1);

namespace Locadora\Locacao\Aplicacao;

use Locadora\Compartilhado\Dominio\Periodo;
use Locadora\Frota\Dominio\CategoriaRepository;
use Locadora\Frota\Dominio\VeiculoRepository;
use Locadora\Locacao\Aplicacao\DTO\DisponibilidadeDTO;
use Locadora\Locacao\Dominio\Cobranca;
use Locadora\Locacao\Dominio\LocacaoRepository;
use Locadora\Locacao\Dominio\Ocupacao;
use Locadora\Locacao\Dominio\PoliticaDeCobranca;
use Psr\Clock\ClockInterface;

final readonly class ConsultarDisponibilidadeService
{
    public function __construct(
        private CategoriaRepository $categorias,
        private VeiculoRepository $veiculos,
        private LocacaoRepository $locacoes,
        private PoliticaDeCobranca $politica,
        private ClockInterface $relogio,
    ) {
    }

    /** @return list<DisponibilidadeDTO> */
    public function executar(\DateTimeImmutable $retirada, \DateTimeImmutable $devolucao): array
    {
        $periodo = new Periodo($retirada, $devolucao);
        $agora = $this->relogio->now();

        $resultado = [];
        foreach ($this->categorias->todas(somenteAtivas: true) as $categoria) {
            $ocupados = $this->locacoes->periodosOcupados($categoria->id(), $periodo, $agora);
            $livres = $this->veiculos->emOperacao($categoria->id()) - Ocupacao::pico($periodo, $ocupados);
            $resultado[] = new DisponibilidadeDTO(
                $categoria,
                max(0, $livres),
                $periodo->diarias($this->politica->toleranciaMinutos),
                Cobranca::somar($this->politica->daReserva($periodo, TarifaContratadaMapper::de($categoria->tarifa()), [])),
            );
        }

        return $resultado;
    }
}
