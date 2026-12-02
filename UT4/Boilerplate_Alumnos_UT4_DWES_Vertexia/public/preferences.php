<?php
require_once __DIR__ . '/../app/bootstrap.php';

$allowedViews = ['comfortable', 'compact'];
$viewMode = 'comfortable';
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO EXAMEN: valida comfortable/compact, establece una cookie de 30 días
    // independiente de la sesión y redirige antes de generar HTML.
    $vista=$_POST['view_mode'];
    setcookie('view_mode', $vista, [
            'expires' => time() + (60*60*24*30),
            'path' => '/',
            'httponly' => $isHttps,
            'secure' => true,
            'samesite' => 'Lax'
    ]
    );
    $message='Densidad configuarada';
} else {
    // TODO EXAMEN: lee la cookie y usa comfortable si falta o no está permitida.
    $viewMode= $_COOKIE['view_mode']??'comfortable';
    if(!in_array($viewMode, $allowedViews,true)) {
        $valor = 'comfortable';
    }
    $message='Densidad configuarada';
}

$user = currentUser();
$pageTitle = 'Preferencias';
$pageDescription = 'Elige la densidad con la que quieres consultar el dashboard.';
$sectionLabel = 'Configuración';
$activeNav = 'preferences';

require __DIR__ . '/partials/header.php';
?>

<div class="settings-grid">
    <section class="panel settings-panel">
        <div class="panel-heading">
            <div><p class="eyebrow">PREFERENCIA PERSONAL</p><h2>Densidad del dashboard</h2></div>
            <span class="round-icon" aria-hidden="true">⌘</span>
        </div>
        <p class="muted-copy">Comfortable ofrece más espacio para leer. Compact reduce los espacios y deja ver más información a la vez. La elección se conserva durante 30 días y no cambia permisos ni datos.</p>
        <?php if ($message !== null): ?>
            <div class="alert alert-success" role="status"><?= e((string) $message) ?></div>
        <?php endif; ?>
        <form class="form-stack settings-form" method="post" action="/preferences.php">
            <fieldset class="mode-fieldset">
                <legend>Selecciona una opción</legend>
                <div class="mode-choice-grid">
                    <label class="mode-choice <?= $viewMode === 'comfortable' ? 'is-selected' : '' ?>">
                        <input class="mode-choice-radio" type="radio" name="view_mode" value="comfortable" <?= $viewMode === 'comfortable' ? 'checked' : '' ?>>
                        <span class="mode-choice-card">
                            <span class="mode-choice-heading"><strong>Comfortable</strong><span class="mode-check" aria-hidden="true">✓</span></span>
                            <small>Más separación y lectura relajada.</small>
                            <span class="density-preview density-preview-comfortable" aria-hidden="true"><i></i><i></i><i></i></span>
                        </span>
                    </label>
                    <label class="mode-choice <?= $viewMode === 'compact' ? 'is-selected' : '' ?>">
                        <input class="mode-choice-radio" type="radio" name="view_mode" value="compact" <?= $viewMode === 'compact' ? 'checked' : '' ?>>
                        <span class="mode-choice-card">
                            <span class="mode-choice-heading"><strong>Compact</strong><span class="mode-check" aria-hidden="true">✓</span></span>
                            <small>Menos espacio, más contenido visible.</small>
                            <span class="density-preview density-preview-compact" aria-hidden="true"><i></i><i></i><i></i></span>
                        </span>
                    </label>
                </div>
            </fieldset>
            <button class="button button-primary" type="submit">Guardar preferencia <span aria-hidden="true">→</span></button>
        </form>
    </section>

    <aside class="panel preference-preview">
        <div class="preview-label"><span class="live-dot"></span> ASÍ CAMBIA LA VISTA</div>
        <div class="preview-card">
            <div class="preview-card-top"><span class="preview-project-icon">A</span><span class="status-pill status-progress">Desarrollo</span></div>
            <p class="eyebrow">PROYECTO · 101</p>
            <h3>Atlas ERP</h3>
            <p class="muted-copy">Northwind Retail</p>
            <div class="preview-progress"><span></span></div>
            <div class="preview-footer"><span>Actividad del equipo</span><strong>En curso</strong></div>
        </div>
        <div class="preference-explainer">
            <span class="explainer-mark">↔</span>
            <p>La opción se aplica al dashboard después de guardar. Los datos y las acciones disponibles siguen siendo los mismos.</p>
        </div>
    </aside>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
