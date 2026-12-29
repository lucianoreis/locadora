<?php

declare(strict_types=1);

namespace Locadora\Locacao\Dominio\Evento;

use Locadora\Compartilhado\Dominio\Dinheiro;
use Locadora\Compartilhado\Dominio\EventoDeDominio;

final readonly class PagamentoRegistrado extends EventoDeDominio
{
    public function __construct(string $agregadoId, \DateTimeImmutable $ocorridoEm, public string $forma, public int $valorCentavos)
    {
        parent::__construct($agregadoId, $ocorridoEm);
    }

    public function descricao(): string
    {
        $valor = Dinheiro::deCentavos(abs($this->valorCentavos))->formatado();

        return ($this->valorCentavos < 0 ? 'Reembolso' : 'Pagamento')." de $valor ({$this->forma})";
    }
}
