<h1>Iniciar sesión</h1>

<?php if ($mensaje !== ''): ?>
    <p><strong><?= e($mensaje) ?></strong></p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label for="email">Email:</label><br>
        <input type="email" name="email" id="email" required>
    </p>
    <p>
        <label for="password">Contraseña:</label><br>
        <input type="password" name="password" id="password" required>
    </p>
    <button type="submit">Entrar</button>
</form>