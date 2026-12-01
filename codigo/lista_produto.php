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