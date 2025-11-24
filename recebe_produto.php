<?php
session_start();
if(!isset($_SESSION['id'])) { header("Location: entrada.php"); exit; }
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Novo Produto</h2>
    <form action="salva_produto.php" method="POST">
        <label>Nome do Produto:</label>
        <input type="text" name="nome_produto" required>
        <input type="submit" value="Salvar Produto">
    </form>
</body>
</html>