<h1>Cerrar sesión</h1>
<p>¿Seguro que quieres cerrar tu sesión actual?</p>

<form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <button type="submit">Sí, cerrar sesión</button>
</form>

<p><a href="dashboard.php">Cancelar y volver al dashboard</a></p>