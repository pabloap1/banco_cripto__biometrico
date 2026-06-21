<?php
require_once 'config.php';

function render_header($title = APP_NAME) {
    $logged = isset($_SESSION['user_id']);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . htmlspecialchars($title) . '</title>';
    echo '<link rel="stylesheet" href="css/style.css"></head><body>';
    echo '<div class="browser-shell"><div class="browser-top"><span></span><span></span><span></span><div></div></div>';
    if ($logged) {
        echo '<div class="app-frame"><aside class="sidebar">';
        echo '<a class="brand" href="dashboard.php"><b>BCB</b><span>Banco Cripto<br>Biometrico</span></a>';
        echo '<nav>';
        echo '<a class="' . active_class('dashboard.php') . '" href="dashboard.php">Cliente</a>';
        echo '<a class="' . active_class('transfer.php') . '" href="transfer.php">Pagos</a>';
        echo '<a class="' . active_class('pos.php') . '" href="pos.php">Seguridad <span class="palm-mini"></span></a>';
        echo '<a class="' . active_class('comercios.php') . '" href="comercios.php">Comercios</a>';
        echo '<a class="' . active_class('configuracion.php') . '" href="configuracion.php">Configuracion</a>';
        echo '<a href="logout.php">Soporte / Salir</a>';
        echo '</nav></aside><main class="content">';
    } else {
        echo '<main class="public-content">';
    }
}

function render_footer() {
    echo '</main></div><footer class="legal"><span>Terminos y Ayuda</span><span>Politica de privacidad</span></footer></div></body></html>';
}

function status_badge($ok, $text) {
    $class = $ok ? 'badge ok' : 'badge danger';
    return '<span class="' . $class . '">' . htmlspecialchars($text) . '</span>';
}
