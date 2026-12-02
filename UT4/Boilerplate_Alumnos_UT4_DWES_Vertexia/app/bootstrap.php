<?php

declare(strict_types=1);

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';

$users = require __DIR__ . '/../data/users.php';
$projects = require __DIR__ . '/../data/projects.php';
$timesheets = require __DIR__ . '/../data/timesheets.php';
