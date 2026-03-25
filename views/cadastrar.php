<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Tarefa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <a href="index.php" style="float: right; color: #667eea; text-decoration: none; font-size: 20px; cursor: pointer;">✕</a>
            <h1>Cadastro de Tarefas</h1>
            <p class="subtitulo">Preencha os dados abaixo para cadastrar uma nova tarefa.</p>

            <form action="index.php?acao=salvar" method="POST">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" placeholder="Descreva a tarefa em detalhes (opcional)"></textarea>

                <label for="prazo">Prazo</label>
                <input type="date" id="prazo" name="prazo">

                <button type="submit">💾 Salvar Tarefa</button>
            </form>

            <div class="botoes-nav" style="margin-top: 20px;">
                <a href="index.php" class="botao botao-home">← Voltar</a>
                <a href="index.php?acao=listar" class="botao botao-novo">📋 Ver Tarefas</a>
            </div>
        </div>
    </div>
</body>
</html>