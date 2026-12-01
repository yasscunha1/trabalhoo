<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="estilo.css">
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