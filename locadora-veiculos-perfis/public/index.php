<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

session_start();

use Services\{Locadora, Auth};
use Models\{JogoConsole, JogoPc};

// Verificar se está logado
if (!Auth::verificarLogin()) {
    header('Location: login.php');
    exit;
}

// Processar logout
if (isset($_GET['logout'])) {
    (new Auth())->logout();
    header('Location: login.php');
    exit;
}

// Instancia a Locadora de Jogos
$locadora = new Locadora();
$mensagem = '';
$usuario = Auth::getUsuario();

// Processar requisições
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar permissões para ações administrativas
    if (isset($_POST['adicionar']) || isset($_POST['deletar']) ||
        isset($_POST['alugar']) || isset($_POST['devolver'])) {
        if (!Auth::isAdmin()) {
            $mensagem = "Você não tem permissão para realizar esta ação.";
            goto renderizar;
        }
    }

    if (isset($_POST['adicionar'])) {
        $modelo = $_POST['modelo'];
        $codigo = $_POST['codigo'];
        $tipo = $_POST['tipo'];

        $jogo = ($tipo == 'Console') ? new JogoConsole($modelo, $codigo) : new JogoPc($modelo, $codigo);
        $locadora->adicionarJogo($jogo);
        $mensagem = "Jogo adicionado com sucesso!";
    } elseif (isset($_POST['alugar'])) {
        $dias = isset($_POST['dias']) ? (int)$_POST['dias'] : 1;
        $mensagem = $locadora->alugarJogo($_POST['modelo'], $dias);
    } elseif (isset($_POST['devolver'])) {
        $mensagem = $locadora->devolverJogo($_POST['modelo']);
    } elseif (isset($_POST['deletar'])) {
        $mensagem = $locadora->deletarJogo($_POST['modelo'], $_POST['codigo']);
    } elseif (isset($_POST['calcular'])) {
        $dias = (int)$_POST['dias_calculo'];
        $tipo = $_POST['tipo_calculo'];
        $valor = $locadora->calcularPrevisaoAluguel($tipo, $dias);
        $mensagem = "Previsão de valor para {$dias} dias: R$ " . number_format($valor, 2, ',', '.');
    }
}

renderizar:
// Inclui o template da view
require_once __DIR__ . '/../views/template.php';