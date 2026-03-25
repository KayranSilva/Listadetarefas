<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <a href="index.php?acao=listar" style="float: right; color: #667eea; text-decoration: none; font-size: 20px; cursor: pointer;">✕</a>
            <h1>Editar Tarefa</h1>
            <p class="subtitulo">Atualize os dados da tarefa abaixo.</p>

            <form action="index.php?acao=atualizar" method="POST">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($tarefa['id']); ?>">

                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" placeholder="Digite o título da tarefa" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" placeholder="Descreva a tarefa em detalhes (opcional)"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>

                <label for="prazo">Prazo</label>
                <input type="date" id="prazo" name="prazo" value="<?php echo htmlspecialchars($tarefa['prazo']); ?>">

                <button type="submit">✏️ Atualizar Tarefa</button>
            </form>

            <div class="botoes-nav" style="margin-top: 20px;">
                <a href="index.php?acao=listar" class="botao botao-home">← Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>
