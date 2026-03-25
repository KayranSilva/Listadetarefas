<?php

require_once 'controllers/tarefaController.php';

$acao = $_GET['acao'] ?? 'home';

$controller = new tarefaController();

switch ($acao) {
    case 'cadastrar':
        $controller->cadastrar();
        break;

    case 'salvar':
        $controller->salvar();
        break;

    default:
        require 'views/home.php';  // Alterado para incluir a view HTML
        break;
}