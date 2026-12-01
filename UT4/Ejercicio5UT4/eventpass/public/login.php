<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

// Si ya está autenticado, lo mandamos directamente al dashboard
if (isAuthenticated()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$mensaje = isset($_GET['expired'])
    ? 'Tu sesión ha expirado por inactividad. Vuelve a iniciar sesión.'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = require __DIR__ . '/../data/users.php';
    $usuarioEncontrado = null;

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            $usuarioEncontrado = $user;
            break;
        }
    }

    if ($usuarioEncontrado !== null && password_verify($password, $usuarioEncontrado['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'       => $usuarioEncontrado['id'],
            'username' => $usuarioEncontrado['username'],
            'email'    => $usuarioEncontrado['email'],
            'role'     => $usuarioEncontrado['role'],
        ];
        $_SESSION['last_activity'] = time();

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Credenciales incorrectas.';
}

render('login', [
    'error'   => $error,
    'mensaje' => $mensaje,
], 'Iniciar sesión - EventPass');