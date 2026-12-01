<?php
require_once __DIR__ . '/../app/bootstrap.php';
$_SESSION["visitas"] = ($_SESSION["visitas"] ?? 0) + 1;
$_SESSION["ultima_seccion"] = "Guia";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Guia</title>
</head>
<body>
<nav>
    <a href="index.php">Inicio</a> |
    <a href="guia.php">Guía</a> |
    <a href="faq.php">FAQ</a>
</nav>
<h1>Hola <?=htmlspecialchars($alias)?> esta es la guia</h1>
<p>Ultima Seccion visitada: <?=htmlspecialchars($ultimaSeccion)?></p>

</body>
</html>