<?php
require_once "sessao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <form action="salvar_produto.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome"> <br><br>

        Preço: <br>
        <input type="number" name="preco"> <br><br>

        Descrição: <br>
        <input type="text" name="descricao"> <br><br>

        Imagem: <br>
        <input type="file" name="imagem"> <br><br>

        <input type="submit" value="Acrescentar">
    </form>
</body>
</html>