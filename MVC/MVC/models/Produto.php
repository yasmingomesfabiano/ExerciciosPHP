<?php
//define o que o sistema é 
//model é responsável pelos dados 

class Produto{
    public static function todos(){  /* public: quer dizer “visível para todo mundo”.
        Qualquer classe pode acessar aquele método ou variável.                         
        static: quer dizer “pertence à classe, e não ao objeto”.
        Você usa sem precisar criar um new MinhaClasse().*/
        return[  //=> atribuidor de atribução de array                                 
            ['nome' => 'Teclado Mecânico', 'preco' => 250],
            ['nome' => 'Mouse Gamer', 'preco' => 150],
            ['nome' => ' Monitor 144hz', 'preco' => 1200]

        ]; 
    }
}


?>