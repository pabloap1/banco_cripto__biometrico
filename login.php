<?php
session_start();
require 'db.php';
require_once 'partials.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: dashboard.php');
        exit();
    }

    $error = 'Usuario o contrasena incorrectos.';
}

render_header('Login - ' . APP_NAME);
?>
<section class="form-panel">
    <h2>Iniciar sesion</h2>
    <?php if ($error): ?><p class="message"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form action="login.php" method="post">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contrasena" required>
        <button type="submit">Entrar</button>
    </form>
    <p class="api-note">No tienes cuenta? <a href="register.php">Registrate aqui</a></p>
</section>
<?php render_footer(); ?>
