<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <form action="salvar_usuario.php" method="post">

        Nome: <br>
        <input type="text" name="nome"><br>

        E-mail: <br>
        <input type="text" name="email"><br>

        Senha: <br>
        <input type="text" name="senha"><br>

        <form>
            <input type="checkbox" name="termos">
            Aceito os termos de uso.

            <br>

            <input type="submit" value="Enviar">
        </form>

     
    </form>
</body>

</html>