<?php
require_once __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // TODO EXAMEN: rechaza las peticiones que no utilicen POST.
    http_response_code(501);
    exit();
}

// TODO EXAMEN: vacía y destruye la sesión, elimina su cookie cuando
// corresponda, conserva la cookie de preferencia y redirige al login.
$_SESSION = [];
session_set_cookie_params([
    'expires' => time() - (86400 * 30),
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_destroy();
http_response_code(501);
header('Location: login.php' );
exit();
