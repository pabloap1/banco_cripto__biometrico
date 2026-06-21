<?php
session_start();
require_once 'partials.php';
render_header('Inicio - ' . APP_NAME);
?>
<section class="hero-public">
    <div>
        <h1>Banco Cripto Biometrico</h1>
        <p>
            Plataforma demostrativa que combina cuentas bancarias en PHP/MySQL,
            transferencias internas y verificacion biometrica de palma usando el API
            cripto con ESPCAM. El cliente administra sus fondos y el comercio registra
            o valida identidades antes de afiliar pagos.
        </p>
        <div class="actions">
            <a class="btn" href="login.php">Iniciar sesion</a>
            <a class="btn secondary" href="register.php">Crear cuenta</a>
        </div>
    </div>
    <div class="metric palm-card">
        <h3>Pagos con palma</h3>
        <span class="palm-icon"></span>
        <p class="api-note">ESPCAM envia capturas al API Python y PHP consume los endpoints para comercios.</p>
    </div>
</section>
<?php render_footer(); ?>
