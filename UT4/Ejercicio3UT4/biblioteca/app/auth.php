<?php
declare(strict_types=1);

function isAuthenticated(): bool {
    return isset($_SESSION['usuario']);
}

function currentUser(): ?array {
    return $_SESSION['usuario'] ?? null;
}

function requireAuth(): void {
    if (!isAuthenticated()) {
        header("Location: login.php");
        exit;
    }
}

function logout(): void{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'] ?: '/',
                'domain' => $params['domain'],
                'secure' => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?: 'Lax',
            ]
        );
    }
    session_destroy();
}