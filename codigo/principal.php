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

        <a href="cardapio.php">Cardápio</a>
        <br><br>

        <a href="pedido.php">Ver Pedidos</a>

    <?php


    } else {

    ?>
        <h2>Cardápio Digital</h2>

        <p>Bem-vindo, <?php echo $_SESSION['nome']; ?></p>

        <h2>Nosso Cardápio</h2>

        <iframe src="cardapio.php" 
        width="100%" 
        height="600px"
        style="border: 1px solid black;">
        </iframe>

        <p>Escolha sua comida favorita!</p>

        <a href="carrinho.php">Meu Carrinho</a>

        <br><br>

        <?php

        $sql = "SELECT * FROM produto";

        $produtos = mysqli_query($conexao, $sql);

        while ($produto = mysqli_fetch_array($produtos)) {

        ?>

            <div>

                <p>Nome: <?php echo $produto['nome']; ?></p>

                <p>Descrição: <?php echo $produto['descricao']; ?></p>

                <p>Preço: R$ <?php echo $produto['preco']; ?></p>

                <form action="adicionar_carrinho.php" method="POST">

                    <input type="hidden" name="idproduto"
                        value="<?php echo $produto['id']; ?>">

                  
                    <br><br>

                    <input type="submit" value="Adicionar ao pedido">

                </form>

            </div>

        <?php
        }
        ?>

    <?php
    }
    ?>

    <br>
    <br>

    <a href="sair.php">Sair</a>

</body>

</html>
