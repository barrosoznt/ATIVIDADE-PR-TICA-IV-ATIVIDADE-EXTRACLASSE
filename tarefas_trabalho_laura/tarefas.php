<?php
require 'conexao.php';
require 'auth.php';

$usuario_id = $_SESSION['usuario_id'];
$busca = $_GET['busca'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM tarefas WHERE usuario_id = ?";
$params = [$usuario_id];

if ($busca) {
    $sql .= " AND descricao LIKE CONCAT('%', ?, '%')";
    $params[] = $busca;
}
if ($status !== '') {
    $sql .= " AND concluida = ?";
    $params[] = $status;
}
$sql .= " ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<div class="card">
    <h3>Filtrar Tarefas</h3>
    <form method="GET" class="flex-row">
        <input type="text" name="busca" placeholder="Buscar descrição..." value="<?= htmlspecialchars($busca) ?>" style="flex: 2;">
        <select name="status" style="flex: 1;">
            <option value="">Todos Status</option>
            <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Pendentes</option>
            <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Concluídas</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtrar</button>
    </form>
    
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Título</th>
                <th>Descrição</th>
                <th width="200">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tarefas as $t): ?>
            <tr class="<?= $t['concluida'] ? 'status-concluida' : '' ?>">
                <td><?= $t['concluida'] ? 'Concluída' : 'Pendente' ?></td>
                <td><?= htmlspecialchars($t['titulo']) ?></td>
                <td><?= htmlspecialchars($t['descricao']) ?></td>
                <td>
                    <?php if (!$t['concluida']): ?>
                        <a href="concluir_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-success">✓</a>
                    <?php endif; ?>
                    <a href="editar_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-primary">Alterar</a>
                    <a href="excluir_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir?');">X</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require 'includes/footer.php'; ?>