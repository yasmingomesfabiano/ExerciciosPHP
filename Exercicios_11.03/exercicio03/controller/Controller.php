<?php

// CONTROLLER - Orquestrador (MVC Central)
// Recebe pedido → Pega dados do Model → Mostra View


require_once __DIR__ . '/../model/Produto.php';  // ← Carrega Model (sobe 1 pasta)

class Controller {
    private $model;  // ← Guarda referência ao Model


    // CONSTRUTOR - Executa SEMPRE ao criar "new Controller()"

    public function __construct() {
        $this->model = new Produto();  // ← SEMPRE cria Model na inicialização
    }

 
    // MÉTODO LISTAR - Mostra TODOS os produtos
    // Fluxo: Index.php → Controller::listar() → Model → View

    public function listar() {
        $produtos = $this->model->getTodos();           // ← Pega TODOS do Model
        require __DIR__ . '/../view/lista.php';         // ← Carrega VIEW lista
        // $produtos fica disponível na view/lista.php automaticamente
    }

    // MÉTODO DETALHE - Mostra 1 produto específico
    // URL exemplo: ?acao=detalhe&id=3

    public function detalhe($id) {
        $produto = $this->model->getPorId($id);         // ←  Busca produto por ID
        if ($produto) {                                 // ←  Se achou
            require __DIR__ . '/../view/detalhe.php';   // ← Carrega VIEW detalhe
            // $produto fica disponível na view/detalhe.php
        } else {
            echo "<h1>Produto ID $id não encontrado!</h1>";
            echo "<a href='?acao=listar'>← Voltar</a>";
        }
    }
}
?>
