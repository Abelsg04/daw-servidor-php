<?php

declare(strict_types=1);

/**
 * Busca una cuenta por email. Devuelve null si no existe.
 */
function findUserByEmail(array $users, string $email): ?array
{
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }

    return null;
}

/**
 * Comprueba si hay una identidad autenticada en la sesión.
 */
function isAuthenticated(): bool
{
    return isset($_SESSION['user']['id']);
}

/**
 * Devuelve los datos mínimos de la persona autenticada.
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * TODO EXAMEN: si no hay una persona autenticada, redirige a /login.php
 * y termina la petición.
 */
function requireAuth(): void
{
    if(!isAuthenticated()) {
        header('Location:/auth/login.php');
    }
}

/**
 * TODO EXAMEN: exige el rol indicado en el servidor.
 * Si el rol no coincide, responde con HTTP 403 y termina la petición.
 */
function requireRole(string $role): void
{
    if(currentUser()['role'] === $role) {
        http_response_code(403);
        exit();
    }
}
