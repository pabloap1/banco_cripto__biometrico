<?php
session_start();
require 'db.php';
require_once 'partials.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_user = trim($_POST['target_user'] ?? '');
    $target_cedula = trim($_POST['target_cedula'] ?? '');
    $amount = (float)($_POST['amount'] ?? 0);

    $stmt = $pdo->prepare('SELECT balance FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $sender = $stmt->fetch();

    if ($amount <= 0) {
        $message = 'El monto debe ser mayor que cero.';
    } elseif ($sender && (float)$sender['balance'] >= $amount) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND cedula = ?');
        $stmt->execute([$target_user, $target_cedula]);
        $receiver = $stmt->fetch();

        if ($receiver) {
            try {
                $pdo->beginTransaction();
                $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?')->execute([$amount, $_SESSION['user_id']]);
                $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?')->execute([$amount, $receiver['id']]);
                $pdo->prepare('INSERT INTO transactions (sender_id, receiver_id, amount, status) VALUES (?, ?, ?, ?)')->execute([$_SESSION['user_id'], $receiver['id'], $amount, 'aprobada']);
                $pdo->commit();
                $message = 'Transferencia realizada con exito.';
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = 'Error en la transaccion: ' . $e->getMessage();
            }
        } else {
            $message = 'Destinatario no encontrado o datos incorrectos.';
        }
    } else {
        $message = 'Saldo insuficiente.';
    }
}

render_header('Transferir fondos - ' . APP_NAME);
?>
<section class="form-panel">
    <h2>Transferir fondos</h2>
    <?php if ($message): ?><p class="message"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
    <form action="transfer.php" method="post">
        <input type="text" name="target_user" placeholder="Usuario destino" required>
        <input type="text" name="target_cedula" placeholder="Cedula destino" required>
        <input type="number" step="0.01" name="amount" placeholder="Monto en USD" min="0.01" required>
        <button type="submit">Transferir</button>
    </form>
</section>
<?php render_footer(); ?>
