<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        function confirmarDelecao(id) {
            if (confirm('Tem certeza que deseja deletar esta tarefa?')) {
                window.location.href = 'index.php?acao=deletar&id=' + id;
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Minhas Tarefas</h1>
            
            <?php 
                $msg = $_GET['msg'] ?? '';
                if ($msg === 'sucesso'): ?>
                    <div class="mensagem-sucesso">
                        ✓ Tarefa cadastrada com sucesso!
                    </div>
                <?php elseif ($msg === 'atualizado'): ?>
                    <div class="mensagem-sucesso">
                        ✓ Tarefa atualizada com sucesso!
                    </div>
                <?php elseif ($msg === 'deletado'): ?>
                    <div class="mensagem-sucesso">
                        ✓ Tarefa deletada com sucesso!
                    </div>
                <?php elseif ($msg === 'erro'): ?>
                    <div class="mensagem-erro">
                        ✗ Erro ao processar a tarefa. Tente novamente.
                    </div>
                <?php endif; ?>

            <div class="botoes-nav">
                <a href="index.php" class="botao botao-home">← Voltar à Home</a>
                <a href="index.php?acao=cadastrar" class="botao botao-novo">+ Nova Tarefa</a>
            </div>

            <?php if (empty($tarefas)): ?>
                <div class="vazio">
                    <p>Nenhuma tarefa cadastrada ainda.</p>
                </div>
            <?php else: ?>
                <div class="tarefas-lista">
                    <?php foreach ($tarefas as $tarefa): ?>
                        <div class="tarefa-item">
                            <div class="tarefa-titulo">
                                <h3><?php echo htmlspecialchars($tarefa['titulo']); ?></h3>
                                <span class="status"><?php echo $tarefa['status']; ?></span>
                            </div>
                            
                            <?php if (!empty($tarefa['descricao'])): ?>
                                <p class="tarefa-descricao"><?php echo htmlspecialchars($tarefa['descricao']); ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($tarefa['prazo'])): ?>
                                <p class="tarefa-prazo">📅 Prazo: <?php echo date('d/m/Y', strtotime($tarefa['prazo'])); ?></p>
                            <?php endif; ?>

                            <div class="tarefa-acoes">
                                <a href="index.php?acao=editar&id=<?php echo htmlspecialchars($tarefa['id']); ?>" class="botao-acao botao-editar">✏️ Editar</a>
                                <button type="button" class="botao-acao botao-deletar" onclick="confirmarDelecao('<?php echo htmlspecialchars($tarefa['id']); ?>')">🗑️ Deletar</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

