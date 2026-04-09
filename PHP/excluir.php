<?php
require 'conexao.php';
session_start();
// Verifica se o ID foi passado via GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Prepara a consulta SQL para excluir o corretor pelo ID
    $sql = "DELETE FROM corretores WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redireciona para a página principal após a exclusão
        $_SESSION['info'] = "3";
        header("Location: ../index.php");
        exit();
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }
} else {
    echo "ID inválido!";
}
?>
