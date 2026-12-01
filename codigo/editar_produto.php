<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="estilo.css">
</head>
<body>
    
</body>
</html>
<?php
require_once "conexao.php";

$idproduto = $_GET['idproduto'];

$sql = "SELECT * FROM produto WHERE idproduto = ?";


$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idproduto);
mysqli_stmt_execute($comando);
$produtos = mysqli_stmt_get_result($comando);

$produto = mysqli_fetch_array($produtos)

?>

<form action="atualizar_produto.php" method="POST">

    <input type="hidden" name="idproduto"
        value="<?php echo $produto['idproduto']; ?>">

    Nome:

    <input type="text" name="nome"
        value="<?php echo $produto['nome']; ?>">
    <br><br>

    Descrição:

    <input type="text" name="descricao"
        value="<?php echo $produto['descricao']; ?>">

    <br><br>

    Preço:

    <input type="text" name="preco"
        value="<?php echo $produto['preco']; ?>">

    <br><br>

    <input type="submit" value="Salvar alterações">

</form>