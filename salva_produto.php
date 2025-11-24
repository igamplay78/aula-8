<?php
session_start();
require 'conexao.php';

if(isset($_SESSION['id']) && isset($_POST['nome_produto'])) {
    $nome = $_POST['nome_produto'];
    $id_criador = $_SESSION['id'];

    $sql = "INSERT INTO produtos (nome, id_criador) VALUES (:nome, :criador)";
    $sth = $conexao->prepare($sql);
    $sth->execute([':nome' => $nome, ':criador' => $id_criador]);

    echo "Produto cadastrado! <a href='mostra.php'>Ver lista</a>";
} else {
    echo "Erro de permissão ou dados.";
}
?>