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

    case 'listar':
        $controller->listar();
        break;

    case 'editar':
        $controller->editar();
        break;

    case 'atualizar':
        $controller->atualizar();
        break;

    case 'deletar':
        $controller->deletar();
        break;

    default:
        require 'views/home.php';
        break;
}