<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
  
   
</head>
<body>
   
    <h1> Produtos</h1>
    
    <table>
        <tr> 
            <th>ID</th>
            <th>Produto</th>
            <th>Preço</th>
            <th>Ação</th>
        </tr>
        <?php foreach ($produtos as $produto): ?>  <!-- Loop: 1 linha = 1 produto -->
        <tr>
            <td><?= $produto['id'] ?></td>                           <!-- ID -->
            <td><?= htmlspecialchars($produto['nome']) ?></td>       <!-- Nome seguro (anti-XSS) -->
            <td class="preco">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>  <!-- Preço formatado BR -->
            <!-- Link gera URL: ?acao=detalhe&id=1, ?acao=detalhe&id=2, etc. -->
            <td><a href="?acao=detalhe&id=<?= $produto['id'] ?>">Detalhes</a></td>
        </tr>
        <?php endforeach; ?>  <!-- Fim do loop -->
    </table>
</body>
</html>
