<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa um Jogo de PC no sistema
 */
class JogoPc extends Jogo implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_PC;
    }

    public function alugar(): string {
        if ($this->disponivel) {
            $this->disponivel = false;
            return "Jogo de PC '{$this->modelo}' alugado com sucesso!";
        }
        return "Jogo de PC '{$this->modelo}' não está disponível.";
    }

    public function devolver(): string {
        if (!$this->disponivel) {
            $this->disponivel = true;
            return "Jogo de PC '{$this->modelo}' devolvido com sucesso!";
        }
        return "Jogo de PC '{$this->modelo}' já está na locadora.";
    }
}