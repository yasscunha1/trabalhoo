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
    text-align: center;
}

h2 {
    color: #c0392b;
}

.usuario {
    max-width: 350px;
    margin: 15px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    text-align: center;
}

a {
    background: #c0392b;
    color: white;
    padding: 8px 20px;
    border-radius: 5px;
    text-decoration: none;
}

a:hover {
    background: #a5301f;
}
</style>
</head>
<body>
    
</body>
</html>
<?php
require_once "conexao.php";

$sql = "SELECT * FROM usuarios";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$usuario = mysqli_stmt_get_result($comando);

while ($usuarios = mysqli_fetch_array($usuario)) {

?>

    <div>

        <p>Nome: <?php echo $usuarios['nome']; ?></p>


        <a href='editar_usuario.php?id_usuarios=<?php echo $usuarios['id_usuarios']; ?>'>Editar</a>

        <br>
    </div>

<?
}
?>