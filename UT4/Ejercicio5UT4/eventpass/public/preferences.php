<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $action = $_POST['action'] ?? 'save';

    if ($action === 'reset') {
        // Borramos ambas cookies poniéndoles fecha pasada
        setcookie('theme', '', ['expires' => time() - 3600, 'path' => '/', 'secure' => $isHttps, 'samesite' => 'Lax']);
        setcookie('size', '', ['expires' => time() - 3600, 'path' => '/', 'secure' => $isHttps, 'samesite' => 'Lax']);
    } else {
        $theme = $_POST['theme'] ?? 'claro';
        $size = $_POST['size'] ?? 'normal';

        if (!in_array($theme, ['claro', 'oscuro'], true)) {
            $theme = 'claro';
        }
        if (!in_array($size, ['normal', 'compacto'], true)) {
            $size = 'normal';
        }

        $expiracion = time() + (30 * 24 * 60 * 60); // 30 días
        setcookie('theme', $theme, ['expires' => $expiracion, 'path' => '/', 'secure' => $isHttps, 'samesite' => 'Lax']);
        setcookie('size', $size, ['expires' => $expiracion, 'path' => '/', 'secure' => $isHttps, 'samesite' => 'Lax']);
    }

    // Redirección PRG para que las nuevas cookies se apliquen al instante
    header('Location: preferences.php');
    exit;
}

render('preferences', [], 'Preferencias - EventPass');