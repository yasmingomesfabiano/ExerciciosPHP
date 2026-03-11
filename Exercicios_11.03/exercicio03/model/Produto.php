<?php

class Produto {
    // Array PRIVADO = só acessível dentro da classe (simula BD)
    private $produtos = [
        ['id' => 1,  'nome' => 'Notebook Dell i7',     'preco' => 4500.00],
        ['id' => 2,  'nome' => 'Mouse Logitech MX',    'preco' => 120.00],
        ['id' => 3,  'nome' => 'Teclado Mecânico RGB', 'preco' => 350.00],
        ['id' => 4,  'nome' => 'Monitor Samsung 24"',  'preco' => 850.00],
        ['id' => 5,  'nome' => 'Headset Gamer Razer',  'preco' => 280.00]
    ];

    
    // MÉTODO: Retorna TODOS os produtos
    // Controller chama: $model->getTodos()
   
    public function getTodos() {
        return $this->produtos;  // ← Devolve array completo com 5 produtos
    }

    
    // MÉTODO: Busca 1 produto por ID
    // Controller chama: $model->getPorId(3)
    // Retorna produto OU null (não encontrado)
  
    public function getPorId($id) {
        foreach ($this->produtos as $produto) {  // ← Percorre cada produto
            if ($produto['id'] == $id) {         // ← Se ID do produto = ID buscado
                return $produto;                 // ← Acha! Devolve produto completo
            }
        }
        return null;  // ← Não achou nenhum produto com esse ID
    }
}
?>
