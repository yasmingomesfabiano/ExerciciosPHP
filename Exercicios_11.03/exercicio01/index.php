

<?php
    require_once 'controller/ListaController.php';

    $controller = new ListaController();
    $acao = $_GET['acao'] ?? 'listar';

    switch ($acao){
        case 'adicionar':
            $controller -> adicionar();
            break;
        default:
            $controller -> listar();
            break;
    }


?>