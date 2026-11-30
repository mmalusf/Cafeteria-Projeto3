<?php
    require "../../autoload.php";

    //Coletar valor do id pela URL
    $idProduto = $_GET['idProduto'];
    $idPedido = $_GET['idPedido'];

    //Instanciar um objeto da classe TipoProdutoDAO
    $dao = new Produto_has_PedidoDAO();

    //Invocar o método para excluir
    $dao->destroy($idProduto, $idPedido);

    //Redirecionar para o index
    header('Location: index.php');

?>