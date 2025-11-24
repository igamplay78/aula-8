<?php
require 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

// Usando prepared statements para segurança
$comando = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
$sth = $conexao->prepare($comando);
$sth->bindParam(':nome', $nome);
$sth->bindParam(':email', $email);
$sth->bindParam(':senha', $senha);

$resultado = $sth->execute();

if($resultado) {
   echo "Usuário ($nome) salvo com sucesso! <a href='entrada.php'>Fazer Login</a>";
} else {
   echo "Erro ao salvar o usuário.";
}
?>