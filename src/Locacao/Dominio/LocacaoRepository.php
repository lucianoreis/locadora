<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio;

use Locadora\Compartilhado\Dominio\Periodo;

interface LocacaoRepository
{
    public function adicionar(Locacao $locacao): void;

    public function obter(string $id): Locacao;

    /** Trava o registro até o fim da transação. */
    public function obterParaAlterar(string $id): Locacao;

    /**
     * Períodos que ocupam carros da categoria. Um carro em atraso segue ocupado até agora,
     * mesmo que o fim combinado já tenha passado.
     *
     * @return list<Periodo>
     */
    public function periodosOcupados(string $categoriaId, Periodo $alvo, \DateTimeImmutable $agora): array;
}
