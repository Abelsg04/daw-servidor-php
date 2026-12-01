<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$nombre = $_SESSION["usuario"]["name"] ?? "Invitado";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inicio</title>
</head>
<body>
<h1>Pagina de inicio</h1>
<h2>Hola <?=e($nombre)?> </h2>
<a href="login.php">Iniciar sesión</a>
<br>
<a href="dashboard.php">Dashboard</a>
<br>
<a href="logout.php">Cerrar sesión</a>
</body>
</html>
