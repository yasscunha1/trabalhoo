<?php
session_start();
require_once "conexao.php";

$id_usuarios = $_SESSION['id_usuarios'];

$valor_total = 0;

foreach ($_SESSION['carrinho'] as $idproduto => $quantidade) {

    $sql = "SELECT * FROM produto WHERE idproduto = ?";
    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "i", $idproduto);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);
    $produto = mysqli_fetch_array($resultado);

    if ($produto) {
        $valor_total += $produto['preco'] * $quantidade;
    }
}

$status = "Pendente";

$sql = "INSERT INTO pedido (valor_total, status, id_usuarios)
        VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "dsi", $valor_total, $status, $id_usuarios);

mysqli_stmt_execute($comando);

unset($_SESSION['carrinho']);

echo "Pedido realizado com sucesso!";
echo "<br><a href='principal.php'>Voltar ao cardápio</a>";
?>
