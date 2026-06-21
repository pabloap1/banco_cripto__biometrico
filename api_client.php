<?php
require_once 'config.php';

function biometric_api_request($path, $payload) {
    $ch = curl_init(rtrim(BIOMETRIC_API_URL, '/') . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20,
    ]);

    $body = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false || $error) {
        return ['ok' => false, 'message' => 'API biometrica no disponible: ' . $error];
    }

    $decoded = json_decode($body, true);
    if (!is_array($decoded)) {
        return ['ok' => false, 'message' => 'Respuesta invalida del API biometrica.'];
    }

    if ($status >= 400) {
        $decoded['ok'] = false;
    }

    return $decoded;
}
