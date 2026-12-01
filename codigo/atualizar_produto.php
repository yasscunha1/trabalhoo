<?php
require_once "conexao.php";

$idproduto = $_POST['idproduto'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];


$sql = "UPDATE produto SET nome = ?, descricao = ?, preco = ? WHERE idproduto = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssdi", $nome, $descricao, $preco, $idproduto);
mysqli_stmt_execute($comando);

header("Location: lista_produto.php");
?>