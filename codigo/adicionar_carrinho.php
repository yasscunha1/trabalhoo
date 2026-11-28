<?php
session_start();
require_once "conexao.php";

$idproduto = $_POST['idproduto'];

$sql = "SELECT * FROM produto WHERE idproduto = '$idproduto'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) > 0) {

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
exit;
?>
