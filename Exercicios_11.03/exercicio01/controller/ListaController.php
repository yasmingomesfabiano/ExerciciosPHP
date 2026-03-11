<?php
    require_once __DIR__ . '/../model/Lista.php';

    class ListaController{
        private $model;

        public function __construct(){
            $this -> model = new Lista();
        }

        public function listar(){
            $tarefas = $this -> model -> getTarefas();
            require_once __DIR__ . '/../views/listar_produtos.php';
        }

        public function adicionar(){
            if ($_SERVER['REQUEST_METHOD'] === 'POST'){
                $nome = trim($_POST['nome'] ?? '');
                $status = trim($_POST['status'] ?? 'pendente');
                
                if(!empty($nome)){
                    $this->model->adicionarTarefas($nome, $status);  // ← "Tarefas" (plural)
                }
            }
                $this->listar();
        }
        
    }
  

?>