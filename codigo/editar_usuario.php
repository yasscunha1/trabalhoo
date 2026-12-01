<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    padding: 20px;
}

h2 {
    text-align: center;
    color: #c0392b;
}

form {
    max-width: 350px;
    margin: 50px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

input {
    background: #c0392b;
    color: white;
    border: none;
    cursor: pointer;
}
</style>

</head>
<body>
    
</body>
</html>
<?php
session_start();
require_once "conexao.php";

$id_usuarios = $_GET['id_usuarios'];

$sql = "SELECT * FROM usuarios WHERE id_usuarios = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id_usuarios);
mysqli_stmt_execute($comando);
$usuario = mysqli_stmt_get_result($comando);

$usuarios = mysqli_fetch_array($usuario);

?>
<form action="atualizar_usuario.php" method="POST">

    <input type="hidden" name="id_usuarios"
        value="<?php echo $usuarios['id_usuarios']; ?>">

    Nome:

    <input type="text" name="nome"
        value="<?php echo $usuarios['nome']; ?>">

    <br><br>

    Email:

    <input type="text" name="email"
    value="<?php echo $usuarios['email']; ?>">

    <br><br>

    <input type="submit" value="Salvar alterações">

</form>