<?php
session_start();
require 'conexao.php';

if(isset($_SESSION['id']) && isset($_POST['id_produto'])) {
    $comentario = $_POST['comentario'];
    $id_produto = $_POST['id_produto'];
    $id_comentador = $_SESSION['id'];

    $sql = "INSERT INTO comentarios (comentario, id_produto, id_comentador) VALUES (:comentario, :id_prod, :id_user)";
    $sth = $conexao->prepare($sql);
    
    $result = $sth->execute([
        ':comentario' => $comentario,
        ':id_prod' => $id_produto,
        ':id_user' => $id_comentador
    ]);

    if($result) {
        echo "Comentário salvo! <a href='mostra.php'>Voltar para produtos</a>";
    } else {
        echo "Erro ao salvar.";
    }
} else {
    echo "Erro: Dados incompletos ou usuário não logado.";
}
?>