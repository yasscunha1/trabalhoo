<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['id_usuarios'])) {
    header("Location: index.php");
    exit;
}

if ($_SESSION['admin'] == true) {
    header("Location: cad_produto.php");
    exit;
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

    <h2>Cardápio Digital</h2>

    <p>Bem-vindo, <?php echo $_SESSION['nome']; ?></p>

    <?php

    // Verifica se é administrador

    if ($_SESSION['admin'] == true) {

    ?>

        <h2>Área do Administrador</h2>

        <a href="cad_produto.php">Cadastrar Produto</a>
        <br><br>

        <a href="listar_produtos.php">Listar Produtos</a>
        <br><br>

        <a href="pedidos.php">Ver Pedidos</a>

    <?php

    } else {

    ?>

        <h2>Nosso Cardápio</h2>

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

                    <input type="hidden" name="produto_id"
                        value="<?php echo $produto['id']; ?>">

                    Quantidade:
                    <input type="number" name="quantidade" value="1" min="1">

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

    <a href="logout.php">Sair</a>

</body>

</html>
