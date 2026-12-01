
<?php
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

        $i = 0;

        while ($i < count($_SESSION['carrinho'])) {

            $idproduto = $_SESSION['carrinho'][$i];

            $sql = "SELECT * FROM produto WHERE id = '$idproduto'";
                $comando = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($comando);
                $produtos = mysqli_stmt_get_result($comando);

            while ($produto = mysqli_fetch_array($produtos)) {
                $produto_id = $produto['idproduto'];
                $produto_nome = $produto['nome'];

            

    ?>

                <div>

                    <p>Nome: <?php echo $produto['nome']; ?></p>

                    <p>Preço: R$ <?php echo $produto['preco']; ?></p>

                    <p>Descrição: <?php echo $produto['descricao']; ?></p>

                    <p>Quantidade: <?php echo $quantidade; ?></p>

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

    <a href="principal.php">Voltar ao cardápio</a>

</body>
</html>