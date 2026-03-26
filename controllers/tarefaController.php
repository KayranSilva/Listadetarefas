<?php

require_once 'models/tarefaModel.php';


class tarefaController
{
    public function cadastrar()
    {
        require 'views/cadastrar.php';
    }

    public function salvar()
    {
        $titulo = $_POST['titulo'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $prazo = $_POST['prazo'] ?? '';

        $model = new tarefaModel();

        $model->salvar($titulo, $descricao, $prazo);

        echo "Tarefa cadastrada com sucesso!";
    }
}