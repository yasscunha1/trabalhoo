<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['admin']) || $_SESSION['admin'] != true) {
    header("Location: principal.php");
}

$sql = "SELECT pedido.*, usuarios.nome
        FROM pedido
        INNER JOIN usuarios
        ON pedido.id_usuarios = usuarios.id_usuarios";

$resultado = mysqli_query($conexao, $sql);
?>

<h2>Pedidos dos clientes</h2>

<?php
while ($pedido = mysqli_fetch_array($resultado)) {
?>

    <div>
        <p>Pedido: <?php echo $pedido['idpedido']; ?></p>
        <p>Cliente: <?php echo $pedido['nome']; ?></p>
        <p>Valor: R$ <?php echo $pedido['valor_total']; ?></p>
        <p>Status: <?php echo $pedido['status']; ?></p>
    </div>

    <hr>

<?php
}
?>

<a href="principal.php">Voltar</a>
