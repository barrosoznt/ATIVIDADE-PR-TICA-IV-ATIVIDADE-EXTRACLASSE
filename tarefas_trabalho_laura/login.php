<?php
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Login inválido.";
    }
}
require 'includes/header.php';
?>
<div class="card card-center">
    <h3 style="text-align: center;">Acessar Sistema</h3>
    <?php if (isset($erro)) echo "<div class='alert alert-error'>$erro</div>"; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Entrar</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">
        <a href="register.php" style="color: #3498db;">Criar nova conta</a>
    </p>
</div>
<?php require 'includes/footer.php'; ?>