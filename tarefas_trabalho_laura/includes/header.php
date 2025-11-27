<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    
    <link rel="stylesheet" href="includes/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php if (isset($_SESSION['usuario_id'])): ?>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="brand">Gerenciador de Tarefas</a>
            <div class="nav-links">
                <a href="index.php">Dashboard</a>
                <a href="tarefas.php">Tarefas</a>
                <a href="nova_tarefa.php">Nova Tarefa</a>
                <a href="logout.php" style="color:#ff6b6b;">Sair</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container">