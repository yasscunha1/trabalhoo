<?php
    require_once "sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="salvar_produto.php">
        Nome: <br>
        <input type="text" name="nome"> <br><br>

         Preço: <br>
        <input type="text" name="preco"> <br><br>

         Descrição: <br>
        <input type="text" name="descricao"> <br><br>

         Imagem: <br>
        <input type="text" name="descricao"> <br><br>

        

        <input type="submit" value="Acrescentar">
    </form>
</body>
</html>