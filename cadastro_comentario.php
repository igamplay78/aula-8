<?php
session_start();
if(!isset($_SESSION['id'])) { header("Location: entrada.php"); exit; }

$id_produto_url = isset($_GET['id_produto']) ? $_GET['id_produto'] : '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Comentar</title>
</head>
<body>
    <h2>Deixe seu comentário</h2>
    
    <form action="salva_comentario.php" method="POST">
        <input type="hidden" name="id_produto" value="<?php echo $id_produto_url; ?>">
        
        <label>Comentário:</label><br>
        <textarea name="comentario" rows="4" cols="50" required></textarea><br><br>
        
        <input type="submit" value="Enviar Comentário">
    </form>
</body>
</html>