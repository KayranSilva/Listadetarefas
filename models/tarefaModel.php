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
}