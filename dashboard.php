<?php
session_start();
require 'db.php';
require_once 'partials.php';
require_login();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare(
    'SELECT t.*, u.username AS receiver_name
     FROM transactions t
     LEFT JOIN users u ON u.id = t.receiver_id
     WHERE t.sender_id = ? OR t.receiver_id = ?
     ORDER BY t.transaction_date DESC
     LIMIT 5'
);
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$transactions = $stmt->fetchAll();

render_header('Panel - ' . APP_NAME);
?>
<section class="top-grid">
    <a class="metric" href="transfer.php">
        <h2>Transferir<br>Fondos</h2>
    </a>
    <div class="metric">
        <h3>Saldo total disponible</h3>
        <strong><?php echo money_fmt($user['balance']); ?></strong>
    </div>
    <a class="metric palm-card" href="pos.php">
        <h3>Pagos con palma</h3>
        <span class="palm-icon"></span>
    </a>
</section>

<section class="dashboard-grid">
    <div class="panel">
        <h2>Transacciones</h2>
        <?php if (!$transactions): ?>
            <div class="transaction">
                <span class="lines"></span>
                <span>#KT-000-Sin movimientos-$0,00</span>
                <span class="check">✓</span>
                <span class="palm-mini"></span>
            </div>
        <?php endif; ?>
        <?php foreach ($transactions as $tx): ?>
            <div class="transaction">
                <span class="lines"></span>
                <span>
                    #KT-<?php echo str_pad($tx['id'], 3, '0', STR_PAD_LEFT); ?>-
                    <?php echo htmlspecialchars($tx['merchant_name'] ?: ($tx['receiver_name'] ?: 'Transferencia')); ?>-
                    <?php echo money_fmt($tx['amount']); ?>-
                    <?php echo date('d/m/y', strtotime($tx['transaction_date'])); ?>
                </span>
                <span class="check">✓</span>
                <span class="palm-mini"></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="panel">
        <h2>Resumen de<br>Gastos</h2>
        <div class="pie"></div>
    </div>
</section>
<?php render_footer(); ?>
