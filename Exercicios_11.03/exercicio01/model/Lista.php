<?php
session_start(); // ← Inicia sessão UNA VEZ

class Lista{
    public function getTarefas(){
        // Cria tarefas iniciais se não existir
        if (!isset($_SESSION['tarefas'])) {
            $_SESSION['tarefas'] = [
                ['nome'=> 'Fazer compras', 'status' => 'pendente'],
                ['nome'=> 'Passear com o cachorro', 'status' => 'pendente']
            ];
        }
        return $_SESSION['tarefas'];
    }

    public function adicionarTarefas($nome, $status = 'pendente'){
        $_SESSION['tarefas'][] = [  // ← ADICIONA na SESSION
            'nome' => $nome,
            'status' => $status
        ];
    }
}
