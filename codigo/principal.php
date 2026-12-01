<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['id_usuarios'])) {
    header("Location: index.php");
    exit;
}

if ($_SESSION['admin'] == true) {
}

$sql = "SELECT * FROM produto";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Digital</title>
<link rel="stylesheet" href="estilo.css">
    <style>
        div {
            border-style: solid;
            margin-top: 5px;
            margin-bottom: 5px;
            width: 240px;
            padding: 10px;
        }
    </style>
</head>

<body>

    <?php

    // Verifica se é administrador

    if ($_SESSION['admin'] == true) {

    ?>

        <h2>Área do Administrador</h2>

        <a href="cad_produto.php">Cadastrar Produto</a>
        <br><br>

        <a href="editar_produto.php">Editar Produto</a>
        <br><br>

        <a href="lista_usuario.php">Lista Usuário</a>

        <br><br>

        <a href="lista_produto.php">Lista Produto</a>


    <?php } ?>

    <iframe src="cardapio.php"
        width="100%"
        height="900px">
    </iframe>


</body>

</html>