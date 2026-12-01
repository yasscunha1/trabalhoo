<?php
session_start();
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

        <a href="pesquisar_produto.php">Pesquisar Produtos</a>
        <h2>Cardápio Digital</h2>

        <p>Bem-vindo, <?php echo $_SESSION['nome']; ?></p>

        <h2>Nosso Cardápio</h2>

        <p>Escolha sua comida favorita!</p>

        <a href="carrinho.php">Meu Carrinho</a>

        <br><br>

        <?php
        require_once "conexao.php";
        $sql = "SELECT * FROM produto";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $produtos = mysqli_stmt_get_result($comando);

            while ($produto = mysqli_fetch_array($produtos)) {
                $produto_id = $produto['idproduto'];
                $produto_nome = $produto['nome'];

        ?>


            <div>

                <p>Nome: <?php echo $produto['nome']; ?></p>

                <p>Descrição: <?php echo $produto['descricao']; ?></p>

                <p>Preço: R$ <?php echo $produto['preco']; ?></p>

                <div>
                <img src="../imagem_produto/<?php echo $produto['imagem']; ?>" width="150">
                </div>


                <form action="adicionar_carrinho.php" method="POST">

                    <input type="hidden" name="idproduto"
                     value="<?php echo $produto['idproduto']; ?>">

                    <p>Quantidade:</p>

                    <input type="number" name="quantidade">
                  
                    <br><br>

                    <input type="submit" value="Adicionar ao pedido">

                </form>

            </div>

        <?php
        }
        ?>
        <br><br>
     <a href="sair.php">Sair</a>
</body>
</html>

       