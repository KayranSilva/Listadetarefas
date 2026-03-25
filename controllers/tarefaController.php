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

        header('Location: index.php?acao=listar&msg=sucesso');
        exit();
    }

    public function listar()
    {
        $model = new tarefaModel();
        $tarefas = $model->listar();
        require 'views/listar.php';
    }

    public function editar()
    {
        $id = $_GET['id'] ?? '';
        $model = new tarefaModel();
        $tarefa = $model->obterPorId($id);
        
        if (!$tarefa) {
            header('Location: index.php?acao=listar&msg=erro');
            exit();
        }
        
        require 'views/editar.php';
    }

    public function atualizar()
    {
        $id = $_POST['id'] ?? '';
        $titulo = $_POST['titulo'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $prazo = $_POST['prazo'] ?? '';

        $model = new tarefaModel();
        $model->atualizar($id, $titulo, $descricao, $prazo);

        header('Location: index.php?acao=listar&msg=atualizado');
        exit();
    }

    public function deletar()
    {
        $id = $_GET['id'] ?? '';
        $model = new tarefaModel();
        $model->deletar($id);

        header('Location: index.php?acao=listar&msg=deletado');
        exit();
    }
}