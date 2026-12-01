<h1>Zona privada (Dashboard)</h1>

<p>Bienvenido, <strong><?= e($user['username']) ?></strong>.</p>
<p>Tu correo: <?= e($user['email']) ?></p>
<p>Tu rol actual: <strong><?= e($user['role']) ?></strong></p>

<h2>Tus próximos eventos</h2>
<ul>
    <li>Charla: Seguridad en aplicaciones PHP — 10:00</li>
    <li>Taller: Sesiones y cookies en profundidad — 12:30</li>
</ul>

<?php if (hasRole('organizer')): ?>
    <p><a href="organizer.php">Ir al panel de organización</a></p>
<?php endif; ?>