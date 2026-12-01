<h1>Bienvenido a EventPass</h1>

<?php if ($user): ?>
    <p>Has iniciado sesión como <strong><?= e($user['username']) ?></strong> (rol: <?= e($user['role']) ?>).</p>
    <p>Puedes acceder a tu <a href="dashboard.php">zona privada</a>.</p>
<?php else: ?>
    <p>Estás navegando como invitado.</p>
    <p><a href="login.php">Inicia sesión</a> para acceder a tu zona privada.</p>
<?php endif; ?>