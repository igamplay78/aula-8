<?php
session_start();
require 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$comando = "SELECT id, nome FROM usuarios WHERE email = :email AND senha = :senha";
$sth = $conexao->prepare($comando);
$sth->bindParam(':email', $email);
$sth->bindParam(':senha', $senha);
$sth->execute();

$linha = $sth->fetch(PDO::FETCH_ASSOC);

if($linha) {
    $_SESSION['id'] = $linha['id'];
    $_SESSION['nome'] = $linha['nome'];
    echo "Bem vindo, {$linha['nome']}! <br>";
    echo "<a href='mostra.php'>Ver Produtos</a> | <a href='recebe_produto.php'>Cadastrar Produto</a>";
} else {
    echo "Usuário ou senha inválidos. <a href='entrada.php'>Tentar novamente</a>";
}
?>