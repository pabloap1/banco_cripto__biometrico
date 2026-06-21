<?php
session_start();
require_once 'partials.php';
require_login();
render_header('Configuracion - ' . APP_NAME);
?>
<section class="form-panel">
    <h2>Configuracion</h2>
    <p class="api-note">API biometrica configurada en: <strong><?php echo htmlspecialchars(BIOMETRIC_API_URL); ?></strong></p>
    <p class="api-note">Puedes cambiarla con la variable de entorno <strong>BIOMETRIC_API_URL</strong>.</p>
</section>
<?php render_footer(); ?>
