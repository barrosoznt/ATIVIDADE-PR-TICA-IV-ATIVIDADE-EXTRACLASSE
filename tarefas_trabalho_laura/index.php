<?php
require 'conexao.php';
require 'auth.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) as t FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmt->execute([$usuario_id]);
$pendentes = $stmt->fetch()['t'];

$stmt = $pdo->prepare("SELECT COUNT(*) as t FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmt->execute([$usuario_id]);
$concluidas = $stmt->fetch()['t'];

$stmt = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$usuario_id]);
$lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>

<div class="card">
    <h3 style="text-align: center;">Progresso</h3>
    <div class="chart-box">
        <canvas id="meuGrafico"></canvas>
    </div>
</div>

<div class="card">
    <h3>Tarefas Pendentes</h3>
    <?php if (count($lista) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><?= htmlspecialchars($t['descricao']) ?></td>
                    <td>
                        <a href="concluir_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-success">✓</a>
                        <a href="editar_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-primary">Editar</a>
                        <a href="excluir_tarefa.php?id=<?= $t['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir?');">X</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="alert alert-info">Tudo em dia! Nenhuma pendência.</p>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
<script>
    const ctx = document.getElementById('meuGrafico');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pendentes', 'Concluídas'],
            datasets: [{
                data: [<?= $pendentes ?>, <?= $concluidas ?>],
                backgroundColor: ['#e74c3c', '#27ae60']
            }]
        }
    });
</script>