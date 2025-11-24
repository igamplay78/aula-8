<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Entrar no Sistema</h2>
    <form action="recebe_entrada.php" method="POST">
        <label>E-mail:</label>
        <input type="email" name="email" required><br><br>
        
        <label>Senha:</label>
        <input type="password" name="senha" required><br><br>
        
        <input type="submit" value="Entrar">
    </form>
</body>
</html>