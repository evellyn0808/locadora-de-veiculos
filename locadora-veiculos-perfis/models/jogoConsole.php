<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa um Jogo de Console no sistema
 */
class JogoConsole extends Jogo implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_CONSOLE;
    }

    public function alugar(): string {
        if ($this->disponivel) {
            $this->disponivel = false;
            return "Jogo de Console '{$this->modelo}' alugado com sucesso!";
        }
        return "Jogo de Console '{$this->modelo}' não está disponível.";
    }

    public function devolver(): string {
        if (!$this->disponivel) {
            $this->disponivel = true;
            return "Jogo de Console '{$this->modelo}' devolvido com sucesso!";
        }
        return "Jogo de Console '{$this->modelo}' já está na locadora.";
    }
}