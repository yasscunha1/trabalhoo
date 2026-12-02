<?php
session_start();
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Carrinho</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <h2>Meu Pedido</h2>

    <?php

    if (isset($_SESSION['carrinho'])) {

        foreach ($_SESSION['carrinho'] as $idproduto => $quantidade) {

            $sql = "SELECT * FROM produto WHERE idproduto = ?";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($comando, "i", $idproduto);
            mysqli_stmt_execute($comando);
            $produtos = mysqli_stmt_get_result($comando);
           

            $produto = mysqli_fetch_array($produtos);

            if ($produto) {
              
    ?>

                <div>

                    <p>Nome: <?php echo $produto['nome']; ?></p>

                    <p>Preço: R$ <?php echo $produto['preco']; ?></p>

                    <p>Descrição: <?php echo $produto['descricao']; ?></p>

                    <p>Quantidade: <?php echo $quantidade; ?></p>

                </div>

    <?php
            }

    
        }

    } else {

        echo "Carrinho vazio!";

    }
    ?>
    <?php
  if (isset($_SESSION['carrinho']) && !empty($_SESSION['carrinho'])) {
?>

    <form action="finalizar_pedido.php" method="POST">
        <input type="submit" value="Finalizar pedido">
    </form>

<?php
}
?>

    <br><br>


</body>
</html>