<?php
require_once "conexao.php";

$id_usuarios = $_POST['id_usuarios'];
$nome = $_POST['nome'];
$email = $_POST['email'];


$sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id_usuarios = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssi", $nome, $email, $id_usuarios);
mysqli_stmt_execute($comando);

header("Location: lista_usuario.php");
?>


