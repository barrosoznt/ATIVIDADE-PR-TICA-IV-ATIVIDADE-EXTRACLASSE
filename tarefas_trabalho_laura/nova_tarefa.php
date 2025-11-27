<?php
require 'conexao.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
    $stmt->execute([$usuario_id, $titulo, $descricao]);
    header("Location: index.php");
    exit;
}
require 'includes/header.php';
?>
<div class="card card-center" style="max-width: 600px;">
    <h2>Nova Tarefa</h2>
    <form method="POST">
        <div class="form-group">
            <label>Título</label>
            <input type="text" name="titulo" required>
        </div>
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" rows="4"></textarea>
        </div>
        <div class="flex-row" style="justify-content: flex-end;">
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar</button>
        </div>
    </form>
</div>
<?php require 'includes/footer.php'; ?>