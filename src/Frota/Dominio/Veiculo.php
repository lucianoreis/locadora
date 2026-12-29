<?php

declare(strict_types=1);

namespace Locadora\Frota\Dominio;

use Locadora\Compartilhado\Dominio\AgregadoRaiz;
use Locadora\Compartilhado\Dominio\Identificador;
use Locadora\Compartilhado\Dominio\RegraViolada;

class Veiculo extends AgregadoRaiz
{
    private string $id;
    private Placa $placa;
    private string $marca;
    private string $modelo;
    private int $ano;
    private string $cor;
    private string $categoriaId;
    private int $quilometragem;
    private StatusVeiculo $status = StatusVeiculo::Disponivel;

    public function __construct(Placa $placa, string $marca, string $modelo, int $ano, string $cor, string $categoriaId, int $quilometragem)
    {
        if ($quilometragem < 0) {
            throw new RegraViolada('quilometragem_invalida', 'A quilometragem não pode ser negativa.');
        }
        $this->id = Identificador::novo();
        $this->placa = $placa;
        $this->categoriaId = $categoriaId;
        $this->quilometragem = $quilometragem;
        $this->descrever($marca, $modelo, $ano, $cor);
    }

    public function atualizar(Placa $placa, string $marca, string $modelo, int $ano, string $cor, string $categoriaId, int $quilometragem): void
    {
        $this->exigirNaoBaixado();
        if ($this->status === StatusVeiculo::Alugado && ($categoriaId !== $this->categoriaId || $quilometragem !== $this->quilometragem)) {
            throw new RegraViolada('veiculo_alugado', 'Categoria e quilometragem não podem mudar enquanto o veículo está alugado.');
        }
        $this->avancarQuilometragem($quilometragem);
        $this->placa = $placa;
        $this->categoriaId = $categoriaId;
        $this->descrever($marca, $modelo, $ano, $cor);
    }

    /** O veículo sai da loja com o cliente. */
    public function entregar(): void
    {
        if ($this->status !== StatusVeiculo::Disponivel) {
            throw new RegraViolada('veiculo_indisponivel', "O veículo {$this->placa->valor()} não está disponível ({$this->status->rotulo()}).");
        }
        $this->status = StatusVeiculo::Alugado;
    }

    /** O veículo volta à loja, direto para a frota ou para a oficina. */
    public function receber(int $quilometragem, bool $paraManutencao): void
    {
        if ($this->status !== StatusVeiculo::Alugado) {
            throw new RegraViolada('veiculo_nao_alugado', 'Só um veículo alugado pode ser devolvido.');
        }
        $this->avancarQuilometragem($quilometragem);
        $this->status = $paraManutencao ? StatusVeiculo::Manutencao : StatusVeiculo::Disponivel;
    }

    public function enviarParaManutencao(): void
    {
        if ($this->status !== StatusVeiculo::Disponivel) {
            throw new RegraViolada('veiculo_indisponivel', 'Só um veículo disponível pode ir para manutenção.');
        }
        $this->status = StatusVeiculo::Manutencao;
    }

    public function liberarDaManutencao(): void
    {
        if ($this->status !== StatusVeiculo::Manutencao) {
            throw new RegraViolada('veiculo_fora_de_manutencao', 'O veículo não está em manutenção.');
        }
        $this->status = StatusVeiculo::Disponivel;
    }

    /** Vendido ou sinistrado: sai da frota, mas o histórico permanece. */
    public function baixar(): void
    {
        $this->exigirNaoBaixado();
        if ($this->status === StatusVeiculo::Alugado) {
            throw new RegraViolada('veiculo_alugado', 'Um veículo alugado não pode ser baixado.');
        }
        $this->status = StatusVeiculo::Baixado;
    }

    private function avancarQuilometragem(int $quilometragem): void
    {
        if ($quilometragem < $this->quilometragem) {
            throw new RegraViolada('quilometragem_invalida', "A quilometragem não pode ser menor que a atual ({$this->quilometragem} km).");
        }
        $this->quilometragem = $quilometragem;
    }

    private function exigirNaoBaixado(): void
    {
        if ($this->status === StatusVeiculo::Baixado) {
            throw new RegraViolada('veiculo_baixado', 'O veículo já saiu da frota.');
        }
    }

    private function descrever(string $marca, string $modelo, int $ano, string $cor): void
    {
        $this->marca = trim($marca);
        $this->modelo = trim($modelo);
        $this->ano = $ano;
        $this->cor = trim($cor);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function placa(): Placa
    {
        return $this->placa;
    }

    public function marca(): string
    {
        return $this->marca;
    }

    public function modelo(): string
    {
        return $this->modelo;
    }

    public function ano(): int
    {
        return $this->ano;
    }

    public function cor(): string
    {
        return $this->cor;
    }

    public function categoriaId(): string
    {
        return $this->categoriaId;
    }

    public function quilometragem(): int
    {
        return $this->quilometragem;
    }

    public function status(): StatusVeiculo
    {
        return $this->status;
    }
}
