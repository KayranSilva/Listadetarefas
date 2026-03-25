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
            <h1>Cadastro de Tarefas</h1>
            <p class="subtitulo">Preencha os dados abaixo para cadastrar uma nova tarefa.</p>

            <form action="index.php?acao=salvar" method="POST">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" placeholder="Descreva a tarefa"></textarea>

                <label for="prazo">Prazo</label>
                <input type="date" id="prazo" name="prazo">

                <button type="submit">Salvar tarefa</button>
            </form>
        </div>
    </div>
</body>
</html>