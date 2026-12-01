<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
requireAuth();
$user = currentUser();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dathboard</title>
</head>
<body>
<h1>Bienvenido al dashboard</h1>
<p><a href="index.php">Volver al inicio</a></p>
</body>
</html>
