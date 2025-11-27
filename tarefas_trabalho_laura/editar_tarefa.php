<?php
require 'conexao.php';
require 'auth.php';

$id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$titulo, $descricao, $id, $usuario_id]);
    header("Location: tarefas.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $usuario_id]);
$t = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$t) { header("Location: tarefas.php"); exit; }
require 'includes/header.php';
?>
<div class="card card-center" style="max-width: 600px;">
    <h2>Editar Tarefa</h2>
    <form method="POST">
        <div class="form-group">
            <label>Título</label>
            <input type="text" name="titulo" value="<?= htmlspecialchars($t['titulo']) ?>" required>
        </div>
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" rows="4"><?= htmlspecialchars($t['descricao']) ?></textarea>
        </div>
        <div class="flex-row" style="justify-content: flex-end;">
            <a href="tarefas.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </div>
    </form>
</div>
<?php require 'includes/footer.php'; ?>