



<?php

// INDEX.PHP - ROTEADOR PRINCIPAL
// Decide qual ação executar baseado na URL


require_once 'controller/Controller.php';  // ← Importa classe Controller da pasta controlador/

$controller = new Controller();             // ← Cria instância do Controller (objeto)

// Pega parâmetros da URL (?acao=detalhe&id=3)
$acao = $_GET['acao'] ?? 'listar';          // ← 'acao' da URL ou 'listar' (padrão)
$id = $_GET['id'] ?? null;                  // ← 'id' da URL ou null (padrão)


// ROTEAMENTO SIMPLES

if ($acao === 'detalhe' && $id) {           // ← Se URL tem ?acao=detalhe&id=3
    $controller->detalhe($id);              // ← Executa método detalhe(3)
} else {
    $controller->listar();                  // ← Executa método listar() (padrão)
}
?>
