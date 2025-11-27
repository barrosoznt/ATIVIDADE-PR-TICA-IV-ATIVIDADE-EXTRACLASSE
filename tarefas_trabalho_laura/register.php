<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao cadastrar.";
    }
}
require 'includes/header.php';
?>
<div class="card card-center">
    <h3 style="text-align: center;">Criar Conta</h3>
    <?php if (isset($erro)) echo "<div class='alert alert-error'>$erro</div>"; ?>
    <form method="POST">
        <div class="form-group">
            <label>Nome</label>
            <input type="text" name="nome" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" required>
        </div>
        <button type="submit" class="btn btn-success btn-block">Cadastrar</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">
        <a href="login.php" style="color: #3498db;">Voltar ao Login</a>
    </p>
</div>
<?php require 'includes/footer.php'; ?>