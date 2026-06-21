<?php
session_start();
require 'db.php';
require_once 'partials.php';
require_once 'api_client.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $cedula = trim($_POST['cedula'] ?? '');
    $image_b64 = trim($_POST['image_b64'] ?? '');

    $api = biometric_api_request('/api/verify', [
        'cedula' => $cedula,
        'image_base64' => $image_b64,
    ]);

    if (!($api['ok'] ?? false)) {
        $message = $api['message'] ?? 'No se pudo verificar la palma.';
    } else {
        $stmt = $pdo->prepare('SELECT id, balance FROM users WHERE cedula = ?');
        $stmt->execute([$cedula]);
        $payer = $stmt->fetch();

        if (!$payer) {
            $message = 'La cedula no existe en el banco.';
        } elseif ((float)$payer['balance'] < $amount) {
            $message = 'Identidad confirmada, pero saldo insuficiente.';
        } else {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?')->execute([$amount, $payer['id']]);
            $pdo->prepare('INSERT INTO transactions (sender_id, receiver_id, amount, merchant_name, biometric_score, status) VALUES (?, ?, ?, ?, ?, ?)')->execute([$payer['id'], $_SESSION['user_id'], $amount, 'POS biometrico', $api['score'] ?? null, 'aprobada']);
            $pdo->commit();
            $message = 'Compra aprobada con palma. Certeza: ' . ($api['score'] ?? 'N/D') . '%.';
        }
    }
}

render_header('Seguridad - ' . APP_NAME);
?>
<section class="form-panel">
    <h2>Pago con palma</h2>
    <?php if ($message): ?><p class="message"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <form action="pos.php" method="post">
        <input type="text" name="cedula" placeholder="Cedula del cliente" required>
        <input type="number" step="0.01" name="amount" placeholder="Monto a pagar" min="0.01" required>
        <textarea name="image_b64" rows="5" placeholder="Imagen base64 del ESPCAM o captura convertida" required></textarea>
        <button type="submit">Autorizar pago</button>
    </form>
    <p class="api-note">Para comercios con ESPCAM, usa la pestana Comercios. Esta pantalla conserva el flujo de seguridad del cliente.</p>
</section>
<?php render_footer(); ?>
