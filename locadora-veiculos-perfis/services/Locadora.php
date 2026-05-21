<?php
namespace Services;
use Models\{Jogo, JogoConsole, JogoPc};

/**
 * Classe responsável por gerenciar as operações da locadora de jogos
 */
class Locadora {
    private array $jogos = [];

    public function __construct() {
        $this->carregarJogos();
    }

    /**
     * Carrega os jogos do arquivo JSON
     */
    private function carregarJogos(): void {
        if (file_exists(ARQUIVO_JSON)) {
            $dados = json_decode(file_get_contents(ARQUIVO_JSON), true);
            foreach ($dados as $dado) {
                if ($dado['tipo'] === 'Console') {
                    $jogo = new JogoConsole($dado['modelo'], $dado['codigo']);
                } else {
                    $jogo = new JogoPc($dado['modelo'], $dado['codigo']);
                }
                $jogo->setDisponivel($dado['disponivel']);
                $this->jogos[] = $jogo;
            }
        }
    }

    /**
     * Salva os jogos no arquivo JSON
     */
    private function salvarJogos(): void {
        $dados = [];
        foreach ($this->jogos as $jogo) {
            $dados[] = [
                'tipo' => ($jogo instanceof JogoConsole) ? 'Console' : 'PC',
                'modelo' => $jogo->getModelo(),
                'codigo' => $jogo->getCodigo(),
                'disponivel' => $jogo->isDisponivel()
            ];
        }
       
        $dir = dirname(ARQUIVO_JSON);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
       
        file_put_contents(ARQUIVO_JSON, json_encode($dados, JSON_PRETTY_PRINT));
    }

    /**
     * Adiciona um novo jogo à locadora
     */
    public function adicionarJogo(Jogo $jogo): void {
        $this->jogos[] = $jogo;
        $this->salvarJogos();
    }

    /**
     * Remove um jogo da locadora
     */
    public function deletarJogo(string $modelo, string $codigo): string {
        foreach ($this->jogos as $key => $jogo) {
            if ($jogo->getModelo() === $modelo && $jogo->getCodigo() === $codigo) {
                unset($this->jogos[$key]);
                $this->jogos = array_values($this->jogos);
                $this->salvarJogos();
                return "Jogo '{$modelo}' removido com sucesso!";
            }
        }
        return "Jogo não encontrado.";
    }

    /**
     * Aluga um jogo por um número específico de dias
     */
    public function alugarJogo(string $modelo, int $dias = 1): string {
        foreach ($this->jogos as $jogo) {
            if ($jogo->getModelo() === $modelo && $jogo->isDisponivel()) {
                $valorAluguel = $jogo->calcularAluguel($dias);
                $mensagem = $jogo->alugar();
                $this->salvarJogos();
                return $mensagem . " Valor do aluguel: R$ " . number_format($valorAluguel, 2, ',', '.');
            }
        }
        return "Jogo não disponível.";
    }

    /**
     * Devolve um jogo alugado
     */
    public function devolverJogo(string $modelo): string {
        foreach ($this->jogos as $jogo) {
            if ($jogo->getModelo() === $modelo && !$jogo->isDisponivel()) {
                $mensagem = $jogo->devolver();
                $this->salvarJogos();
                return $mensagem;
            }
        }
        return "Jogo não encontrado ou já está disponível.";
    }

    /**
     * Retorna a lista de todos os jogos
     */
    public function listarJogos(): array {
        return $this->jogos;
    }

    /**
     * Calcula uma previsão de valor do aluguel
     */
    public function calcularPrevisaoAluguel(string $tipo, int $dias): float {
        if ($tipo === 'Console') {
            return (new JogoConsole('', ''))->calcularAluguel($dias);
        }
        return (new JogoPc('', ''))->calcularAluguel($dias);
    }
}