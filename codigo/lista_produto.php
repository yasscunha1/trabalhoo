<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    padding: 20px;
    text-align: center;
}

h2 {
    color: #c0392b;
}

.produto {
    max-width: 350px;
    margin: 15px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    text-align: center;
}

a {
    background: #c0392b;
    color: white;
    padding: 8px 20px;
    border-radius: 5px;
    text-decoration: none;
}

a:hover {
    background: #a5301f;
}
</style>
</head>
<body>
    
</body>
</html>
<?php
require_once "conexao.php";

$sql = "SELECT * FROM produto";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$produtos = mysqli_stmt_get_result($comando);

while ($produto = mysqli_fetch_array($produtos)) {

?>

    <div>

        <p>Nome: <?php echo $produto['nome']; ?></p>

        <p>Descrição: <?php echo $produto['descricao']; ?></p>

        <p>Preço: <?php echo $produto['preco']; ?></p>

        <a href='editar_produto.php?idproduto=<?php echo $produto['idproduto']; ?>'>Editar</a>

        <br>
    </div>

<?
}
?>