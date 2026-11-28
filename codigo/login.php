<?php
require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $email);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$quantidade = mysqli_num_rows($resultado);

if ($quantidade == 1) {
    $usuarios = mysqli_fetch_array($resultado);
    $senha_banco = $usuarios['senha'];

    if (password_verify($senha, $senha_banco)) {

        session_start();

        $_SESSION['id_usuarios'] = $usuarios['id_usuarios'];
        $_SESSION['nome'] = $usuarios['nome'];
        $_SESSION['email'] = $usuarios['email'];

        if ($email == 'otavio.augusto@gmail.com') {
            if ($senha == '54321') {
                $_SESSION['admin'] = true;
            } else {
                $_SESSION['admin'] = false;
            }
        } else {
            $_SESSION['admin'] = false;
        }

        header("Location: principal.php");

    } else {
        header("Location: index.php");
    }

} else {
    header("Location: index.php");
}

?>