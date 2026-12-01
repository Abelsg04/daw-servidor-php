<?php
require_once __DIR__ . '/../app/bootstrap.php';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Debug de Sesión</title>
</head>
<body>
    <h1>Diagnóstico de Sesión</h1>

    <p><strong>Session ID:</strong> <?= htmlspecialchars(session_id()) ?></p>

    <h2>Contenido de $_SESSION:</h2>
    <pre><?php var_dump($_SESSION); ?></pre>

    <p><a href="index.php">Volver al inicio</a></p>
</body>
</html>