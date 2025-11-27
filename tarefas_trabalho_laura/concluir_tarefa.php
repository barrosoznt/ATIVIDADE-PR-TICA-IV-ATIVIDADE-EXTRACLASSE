<?php
require 'conexao.php';
require 'auth.php';
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['usuario_id']]);
}
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>