<?php
session_start();
if (!isset($_SESSION['id_usuarios'])) {
    header("Location: principal.php");
}
?>