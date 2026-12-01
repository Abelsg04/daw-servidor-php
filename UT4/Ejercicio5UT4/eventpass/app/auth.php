<?php
declare(strict_types=1);
function isAuthenticated(): bool{
    return isset($_SESSION['user']);
}
function currentUser(): ?array{
    return $_SESSION['user'] ?? null;
}
function requireAuth(): void{
    if (!isAuthenticated()) {
        header('Location: login.php');
        exit;
    }
}
function hasRole(string $role): bool{
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === $role;
}
function requireRole(string $role): void{
    requireAuth();
    if (!hasRole($role)) {
        http_response_code(403);
        echo "403 Forbidden - No tienes permisos para acceder a esta página.";
        exit;
    }
}
function logout(): void{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy();
}