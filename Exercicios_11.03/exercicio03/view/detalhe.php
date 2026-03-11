<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produto['nome']) ?></title>
</head>
<body>
    <div class="card">
 
        <!-- DETALHES DO PRODUTO ÚNICO -->
      
        <h1><?= htmlspecialchars($produto['nome']) ?></h1>     <!-- Nome grande -->
        <p><strong>ID:</strong> <?= $produto['id'] ?></p>       <!-- ID pequeno -->
        <p class="preco">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>  <!-- Preço gigante verde -->
        
        <!-- Botão volta para lista (gera ?acao=listar) -->
        <a href="?acao=listar" class="btn">← Voltar</a>
    </div>
</body>
</html>

