<?php
session_start();
require 'conexao.php';

if(!isset($_SESSION['id'])) {
    echo "Você precisa estar logado. <a href='entrada.php'>Login</a>";
    exit;
}

echo "<h2>Lista de Produtos</h2>";
echo "<p>Usuário logado: " . $_SESSION['nome'] . " | <a href='sair.php'>Sair</a></p>";

$sql = "SELECT * FROM produtos";
$resultado = $conexao->query($sql);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nome Produto</th><th>Ação</th></tr>";

while($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $linha['id'] . "</td>";
    echo "<td>" . $linha['nome'] . "</td>";
    echo "<td><a href='cadastro_comentario.php?id_produto=" . $linha['id'] . "'>Comentar</a></td>";
    echo "</tr>";
}
echo "</table>";
?>