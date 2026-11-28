
<?php
session_start();
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Carrinho</title>
</head>

<body>

    <h2>Meu Pedido</h2>

    <?php

    if (isset($_SESSION['carrinho'])) {

        $i = 0;

        while ($i < count($_SESSION['carrinho'])) {

            $idproduto = $_SESSION['carrinho'][$i];

            $sql = "SELECT * FROM produto WHERE id = '$idproduto'";
            $resultado = mysqli_query($conexao, $sql);

            while ($produto = mysqli_fetch_array($resultado)) {

    ?>

                <div>

                    <p>Nome: <?php echo $produto['nome']; ?></p>

                    <p>Descrição: <?php echo $produto['descricao']; ?></p>

                    <p>Preço: R$ <?php echo $produto['preco']; ?></p>

                </div>

    <?php
            }

            $i++;
        }

    } else {

        echo "Carrinho vazio!";

    }
    ?>

    <br><br>

    <a href="cardapio.php">Voltar ao cardápio</a>

</body>
</html>
