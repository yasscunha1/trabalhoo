<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="salvar_usuario.php" method="post">
        
        Nome: <br>
        <input type="text" name="nome"><br>

        E-mail: <br>
        <input type="text" name="email"><br>

        Senha: <br>
        <input type="text" name="senha"><br>

        Tipo: <br>
        <select name="tipo">
            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM tb_trabalho";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $trabalhos = mysqli_stmt_get_result($comando);

            while ($trabalho = mysqli_fetch_array($trabalhos)) {
                $trabalho_id = $trabalho['idtrabalho'];
                $trabalho_nome = $trabalho['nome'];

                echo "<option value='$trabalho_id'>$trabalho_nome</option>";
            }
            ?>
        </select> <br><br>

        <input type="submit" value="Avançar">
    </form>
</body>

</html>