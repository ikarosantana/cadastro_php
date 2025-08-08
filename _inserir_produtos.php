<?php

include '../config/conexao.php';

$codigo_produto = $_POST['codigo_do_produto'];
$nome_produto = $_POST['nome_produto'];
$categoria_produto = $_POST['categoria_produto'];
$quantidade_produto = $_POST['quantidade_produto'];
$fornecedor_produto = $_POST['fornecedor_produto'];

$sql = "INSERT INTO `produtos`(`codigo_do_produto`, `nome_produto`, `categoria_produto`, `quantidade_produto`, `fornecedor_produto`) 
VALUES ('$codigo_produto', '$nome_produto', '$categoria_produto', $quantidade_produto, '$fornecedor_produto')";

$inserir = mysqli_query($conexao, $sql);

?>

DADOS CADASTRADOS!!!