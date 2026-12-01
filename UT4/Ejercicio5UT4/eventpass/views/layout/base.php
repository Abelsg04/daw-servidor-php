<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="theme-<?= e($prefs['theme']) ?> size-<?= e($prefs['size']) ?>">
<nav>
    <a href="index.php">Inicio</a> |
    <a href="preferences.php">Preferencias</a> |
    <?php if ($user): ?>
        <a href="dashboard.php">Dashboard</a> |
        <?php if (hasRole('organizer')): ?>
            <a href="organizer.php">Organización</a> |
        <?php endif; ?>
        <a href="logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="login.php">Iniciar sesión</a>
    <?php endif; ?>
</nav>
<hr>

<main>
    <?= $content ?>
</main>
</body>
</html>