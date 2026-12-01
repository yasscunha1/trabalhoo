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