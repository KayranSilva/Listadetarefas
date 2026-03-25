<?php

class tarefaModel
{
    private $arquivo = 'data/tarefas.json';

    public function salvar($titulo, $descricao, $prazo)
    {
        $tarefas = [];

        if (file_exists($this->arquivo)) {
            $conteudo = file_get_contents($this->arquivo);
            $tarefas = json_decode($conteudo, true) ?? [];
        }

        $tarefas[] = [
            'id' => uniqid(),
            'titulo' => $titulo,
            'descricao' => $descricao,
            'prazo' => $prazo,
            'status' => 'Pendente'
        ];

        file_put_contents($this->arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    }

    public function listar()
    {
        if (!file_exists($this->arquivo)) {
            return [];
        }

        $conteudo = file_get_contents($this->arquivo);
        return json_decode($conteudo, true) ?? [];
    }

    public function obterPorId($id)
    {
        $tarefas = $this->listar();
        
        foreach ($tarefas as $tarefa) {
            if ($tarefa['id'] === $id) {
                return $tarefa;
            }
        }
        
        return null;
    }

    public function deletar($id)
    {
        $tarefas = $this->listar();
        $tarefasAtualizadas = [];
        
        foreach ($tarefas as $tarefa) {
            if ($tarefa['id'] !== $id) {
                $tarefasAtualizadas[] = $tarefa;
            }
        }
        
        file_put_contents($this->arquivo, json_encode($tarefasAtualizadas, JSON_PRETTY_PRINT));
    }

    public function atualizar($id, $titulo, $descricao, $prazo)
    {
        $tarefas = $this->listar();
        
        foreach ($tarefas as &$tarefa) {
            if ($tarefa['id'] === $id) {
                $tarefa['titulo'] = $titulo;
                $tarefa['descricao'] = $descricao;
                $tarefa['prazo'] = $prazo;
                break;
            }
        }
        
        file_put_contents($this->arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    }
}