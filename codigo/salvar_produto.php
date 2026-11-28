<?php
session_start();
require_once "conexao.php";

$nome = $_POST['nome'];
$preco = $_POST['preco'];
$descricao = $_POST['descricao'];

$nome_arquivo = $_FILES['imagem']['name'];
$caminho_temporario = $_FILES['imagem']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_produto/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO produto (nome, preco, descricao, imagem) VALUES (?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssss", $nome, $preco, $descricao, $novo_nome);
mysqli_stmt_execute($comando);

header("Location: principal.php");