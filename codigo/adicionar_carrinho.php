<?php
session_start();
require_once "conexao.php";

$idproduto = $_POST['idproduto'];

$sql = "SELECT * FROM produto WHERE idproduto = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $idproduto);  
    mysqli_stmt_execute($comando);
    $produtos = mysqli_stmt_get_result($comando);

    $produto = mysqli_fetch_array($produtos);
       
    if ($produto) {


        if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = array();
        }

        if (isset($_SESSION['carrinho'][$idproduto])) {
        $_SESSION['carrinho'][$idproduto]++;
        } else {
        $_SESSION['carrinho'][$idproduto] = 1;
        }
    }


header("Location: carrinho.php");

?>
