<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>Cardápio Digital</h2>

        <p>Escolha sua comida favorita!</p>

        <a href="carrinho.php">Meu Carrinho</a>

        <br><br>

        <?php
        require_once "conexao.php";
        $sql = "SELECT * FROM produto";

        $produtos = mysqli_query($conexao, $sql);

        while ($produto = mysqli_fetch_array($produtos)) {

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
                        value="<?php echo $produto['id']; ?>">

                  
                    <br><br>

                    <input type="submit" value="Adicionar ao pedido">

                </form>

            </div>

        <?php
        }
        ?>
</body>
</html>

       