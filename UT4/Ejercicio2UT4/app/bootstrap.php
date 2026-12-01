<?php
declare(strict_types=1);

$isHttps = !empty($_SERVER["HTTPS"])
    && $_SERVER["HTTPS"] !== "off";

ini_set("session.use_strict_mode", "1");

session_set_cookie_params([
    "lifetime" => 0,
    "path"     => "/",
    "secure"   => $isHttps,
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();
$alias = $_SESSION["alias"] ?? "Anonimo";
$ultimaSeccion = $_SESSION["ultima_seccion"] ?? "Ninguna";