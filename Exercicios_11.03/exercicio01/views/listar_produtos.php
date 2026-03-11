<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista</title>
</head>
<body>
    
<form method="POST" action="../../index.php?acao=adicionar">
        <input type="text" name="nome" placeholder="Nova tarefa" required>
        <select name="status">
            <option value="pendente">Pendente</option>
            <option value="concluida">Concluída</option>
        </select>
        <button>Adicionar</button>
    </form>
    <h2>Tarefas (<?= count($tarefas) ?>)</h2> 
    <ul>
        <?php foreach($tarefas as $tarefa):?>
            <li class="<?= $tarefa['status']?>">
                <strong><?= htmlspecialchars($tarefa['nome']) ?></strong>
                <span><?= ucfirst($tarefa['status']) ?></span>
            </li>
        <?php endforeach?>


    </ul>

</body>
</html>