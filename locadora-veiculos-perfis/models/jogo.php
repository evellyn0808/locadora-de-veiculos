<?php
namespace Models;

/**
 * Classe abstrata base para todos os tipos de jogos
 */
abstract class Jogo {
    protected string $modelo; // Título do jogo
    protected string $codigo; // Código único de identificação da mídia/licença
    protected bool $disponivel;

    public function __construct(string $modelo, string $codigo) {
        $this->modelo = $modelo;
        $this->codigo = $codigo;
        $this->disponivel = true;
    }

    /**
     * Calcula o valor do aluguel baseado na quantidade de dias
     */
    abstract public function calcularAluguel(int $dias): float;

    public function isDisponivel(): bool {
        return $this->disponivel;
    }

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getCodigo(): string {
        return $this->codigo;
    }

    public function setDisponivel(bool $disponivel): void {
        $this->disponivel = $disponivel;
    }
}