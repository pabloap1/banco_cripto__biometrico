<?php
session_start();
require 'db.php';
require_once 'partials.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = trim($_POST['cedula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $sexo = $_POST['sexo'] ?? 'Otro';
    $username = trim($_POST['username'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare('INSERT INTO users (cedula, nombre, correo, sexo, username, password) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$cedula, $nombre, $correo, $sexo, $username, $password]);
        $message = 'Registro exitoso. Recibiste 100 USD de saldo inicial.';
    } catch (PDOException $e) {
        $message = 'Error al registrar: ' . $e->getMessage();
    }
}

render_header('Registro - ' . APP_NAME);
?>
<section class="form-panel">
    <h2>Registro de cliente</h2>
    <?php if ($message): ?><p class="message"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <form action="register.php" method="post">
        <input type="text" name="cedula" placeholder="Cedula" required>
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="correo" placeholder="Correo electronico" required>
        <select name="sexo" required>
            <option value="">Seleccione sexo</option>
            <option value="M">Masculino</option>
            <option value="F">Femenino</option>
            <option value="Otro">Otro</option>
        </select>
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contrasena" required>
        <button type="submit">Crear cuenta</button>
    </form>
    <p class="api-note">La biometria de palma se afilia desde la pestana Comercios con el ESPCAM.</p>
</section>
<?php render_footer(); ?>
