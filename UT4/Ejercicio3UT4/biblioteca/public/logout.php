<?php
require_once __DIR__ . '/../app/bootstrap.php';
requireAuth();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logout();
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Logout</title>
</head>
<body>
<form method="post">
    <label for="logout">Hasta la proxima</label>
    <button type="submit" id="logout">Cerrar Sesion</button>
</form>
<p><a href="index.php">Volver al inicio</a></p>
</body>
</html>
