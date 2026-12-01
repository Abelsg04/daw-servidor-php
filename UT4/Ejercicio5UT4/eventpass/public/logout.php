<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';

    if (!verifyToken($token)) {
        http_response_code(403);
        exit('Petición inválida (error CSRF).');
    }

    logout();
    header('Location: index.php');
    exit;
}

render('logout', [], 'Cerrar sesión - EventPass');