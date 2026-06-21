<?php
session_start();
require 'db.php';
require_once 'partials.php';
require_once 'api_client.php';
require_login();

$message = '';
$api_result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cedula = trim($_POST['cedula'] ?? '');
    $account = trim($_POST['account_number'] ?? '');
    $merchant = trim($_POST['merchant_name'] ?? '');
    $image_b64 = trim($_POST['image_b64'] ?? '');

    if ($action === 'register') {
        $api_result = biometric_api_request('/api/register', [
            'cedula' => $cedula,
            'image_base64' => $image_b64,
        ]);

        if ($api_result['ok'] ?? false) {
            $stmt = $pdo->prepare('INSERT INTO merchant_affiliations (merchant_name, cedula, account_number, status) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE merchant_name = VALUES(merchant_name), account_number = VALUES(account_number), status = VALUES(status)');
            $stmt->execute([$merchant, $cedula, $account, 'afiliado']);
            $message = 'Cliente afiliado al comercio y patron biometrico registrado.';
        } else {
            $message = $api_result['message'] ?? 'No se pudo registrar la biometria.';
        }
    }

    if ($action === 'verify') {
        $api_result = biometric_api_request('/api/verify', [
            'cedula' => $cedula,
            'image_base64' => $image_b64,
        ]);
        $message = $api_result['message'] ?? 'Verificacion procesada.';
    }
}

render_header('Comercios - ' . APP_NAME);
?>
<section class="form-panel wide">
    <div class="inline-actions">
        <h2>Comercios ESPCAM + API Criptos</h2>
        <?php echo status_badge(true, 'API: ' . BIOMETRIC_API_URL); ?>
    </div>
    <p class="api-note">
        Esta pestana concentra el uso del ESPCAM. El comercio puede registrar datos,
        afiliar una cuenta y verificar al cliente contra el API cripto biometrico.
    </p>
    <?php if ($message): ?><p class="message"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>

    <div class="esp-live">
        <div>
            <h2>Conexion ESPCAM</h2>
            <p id="esp-status" class="api-note">Buscando captura del ESPCAM...</p>
            <p class="api-note">El ESP debe enviar la foto con <strong>POST <?php echo htmlspecialchars(rtrim(BIOMETRIC_API_URL, '/') . '/upload'); ?></strong>. Cuando llegue, esta pantalla la carga sola.</p>
            <div class="inline-actions">
                <button type="button" id="refresh-esp">Actualizar ahora</button>
                <span id="capture-badge" class="badge danger">Sin captura</span>
            </div>
        </div>
        <div class="esp-preview">
            <img id="esp-preview" alt="Ultima captura ESPCAM">
            <span id="esp-placeholder">Esperando ESPCAM</span>
        </div>
    </div>

    <div class="merchant-grid">
        <form method="post" id="register-form">
            <h2>Registrar y afiliar</h2>
            <input type="hidden" name="action" value="register">
            <input type="text" name="merchant_name" placeholder="Nombre del comercio" required>
            <input type="text" name="cedula" placeholder="Cedula del cliente" required>
            <input type="text" name="account_number" placeholder="Cuenta a afiliar" required>
            <input type="hidden" name="image_b64" class="esp-image-field" required>
            <button type="submit" data-requires-capture disabled>Registrar palma y afiliar</button>
        </form>

        <form method="post" id="verify-form">
            <h2>Verificar cliente</h2>
            <input type="hidden" name="action" value="verify">
            <input type="text" name="cedula" placeholder="Cedula del cliente" required>
            <input type="hidden" name="image_b64" class="esp-image-field" required>
            <button type="submit" data-requires-capture disabled>Verificar con API criptos</button>
            <?php if ($api_result): ?>
                <p class="api-note">Resultado: <?php echo htmlspecialchars(json_encode($api_result, JSON_UNESCAPED_UNICODE)); ?></p>
            <?php endif; ?>
        </form>
    </div>
</section>
<script>
const ESP_API_BASE = <?php echo json_encode(rtrim(BIOMETRIC_API_URL, '/')); ?>;
const statusEl = document.getElementById('esp-status');
const previewEl = document.getElementById('esp-preview');
const placeholderEl = document.getElementById('esp-placeholder');
const badgeEl = document.getElementById('capture-badge');
const fields = Array.from(document.querySelectorAll('.esp-image-field'));
const captureButtons = Array.from(document.querySelectorAll('[data-requires-capture]'));
let lastCapture = null;

function setCaptureState(data) {
    if (!data || !data.ok || !data.raw_base64) {
        statusEl.textContent = data && data.message ? data.message : 'Aun no hay captura recibida del ESPCAM.';
        badgeEl.textContent = 'Sin captura';
        badgeEl.className = 'badge danger';
        captureButtons.forEach((button) => button.disabled = true);
        return;
    }

    lastCapture = data.raw_base64;
    fields.forEach((field) => field.value = lastCapture);
    previewEl.src = data.image_base64;
    previewEl.style.display = 'block';
    placeholderEl.style.display = 'none';
    const date = data.received_at ? new Date(data.received_at * 1000).toLocaleTimeString() : 'ahora';
    statusEl.textContent = `Captura ESPCAM lista (${data.size} bytes, ${date}).`;
    badgeEl.textContent = 'Captura lista';
    badgeEl.className = 'badge ok';
    captureButtons.forEach((button) => button.disabled = false);
}

async function pollEspCapture() {
    try {
        const response = await fetch(`${ESP_API_BASE}/api/latest-image`, { cache: 'no-store' });
        const data = await response.json();
        setCaptureState(data);
    } catch (error) {
        statusEl.textContent = `API biometrica no disponible en ${ESP_API_BASE}.`;
        badgeEl.textContent = 'API desconectada';
        badgeEl.className = 'badge danger';
        captureButtons.forEach((button) => button.disabled = true);
    }
}

document.getElementById('refresh-esp').addEventListener('click', pollEspCapture);
document.querySelectorAll('.merchant-grid form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!lastCapture) {
            event.preventDefault();
            statusEl.textContent = 'Primero espera una captura del ESPCAM.';
        }
    });
});

pollEspCapture();
setInterval(pollEspCapture, 2500);
</script>
<?php render_footer(); ?>
