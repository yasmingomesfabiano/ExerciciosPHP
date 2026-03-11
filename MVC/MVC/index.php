<?php
    require_once 'controllers/ProdutoController.php';
    //Roteamente=o

    $controller = new ProdutoController();
    $controller -> listar();
?>