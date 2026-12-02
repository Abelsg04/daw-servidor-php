<?php
require_once __DIR__ . '/../app/bootstrap.php';

$error = null;
$user = currentUser();
$allowedProjects = [];
$activeProject = null;
$activeProjectId = $_SESSION['active_project_id'] ?? null;
$viewMode = 'comfortable';

// TODO EXAMEN: protege el acceso de personas anónimas.
requireAuth();
// TODO EXAMEN: carga y valida la cookie; aplica comfortable o compact
// a la clase visual del dashboard (el CSS ya implementa ambos modos).

$viewMode= $_COOKIE['view_mode']??'comfortable';

// TODO EXAMEN: limita el listado a los proyectos asignados.
$allowedProjects=$projects;
foreach ($allowedProjects as $allowedProject) {
    if(in_array($allowedProject['project_id'], $user['project_ids'])){
        $allowedProjects[] = $allowedProject;
    }
}


// TODO EXAMEN: procesa la selección POST, valida el proyecto y guarda
// el proyecto activo en sesión solo después de todas las comprobaciones.
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if(in_array($allowedProjects,$_POST['project_id'])){
        $activeProject = $allowedProjects[$_POST['project_id']];
    }
}
// TODO EXAMEN: recupera el proyecto activo validado para mostrar sus datos.


$user = currentUser();
$pageTitle = 'Mis proyectos';
$pageDescription = 'Selecciona un proyecto asignado para consultar su contexto.';
$sectionLabel = 'Portfolio';
$activeNav = 'dashboard';
$headingActionLabel = ($user['role'] ?? '') === 'manager' ? 'Revisar partes' : null;
$headingActionHref = ($user['role'] ?? '') === 'manager' ? '/approve.php' : null;

require __DIR__ . '/partials/header.php';
?>
<?php if ($error !== null): ?>
    <div class="alert alert-error" role="alert"><?= e((string) $error) ?></div>
<?php endif; ?>

<div class="dashboard-grid">
    <section class="panel project-focus">
        <div class="panel-heading">
            <div><p class="eyebrow">CONTEXTO ACTIVO</p><h2>Proyecto seleccionado</h2></div>
            <span class="status-pill status-neutral"><?= is_array($user) ? 'Sesión iniciada' : 'Sesión pendiente' ?></span>
        </div>
        <p class="muted-copy">Elige uno de tus proyectos asignados. La selección se mantendrá mientras dure la sesión.</p>
        <form class="project-selector" method="post" action="/dashboard.php">
            <div class="field">
                <label for="project_id">Proyecto</label>
                <select class="input" id="project_id" name="project_id" required>
                    <option value="">Selecciona un proyecto</option>
                    <?php foreach ($allowedProjects as $project): ?>
                        <option value="<?= e((string) $project['id']) ?>"
                            <?= $activeProjectId === $project['id'] ? 'selected' : '' ?>>
                            <?= e((string) $project['name']) ?> · <?= e((string) $project['client']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="button button-primary" type="submit">Abrir proyecto <span aria-hidden="true">→</span></button>
        </form>

        <?php if (is_array($activeProject)): ?>
            <div class="active-project-card">
                <div class="active-project-symbol"><?= e(strtoupper(substr((string) $activeProject['name'], 0, 1))) ?></div>
                <div class="active-project-content">
                    <p class="eyebrow">PROYECTO ACTIVO · <?= e((string) $activeProject['id']) ?></p>
                    <h3><?= e((string) $activeProject['name']) ?></h3>
                    <p><?= e((string) $activeProject['client']) ?></p>
                </div>
                <span class="status-pill status-progress"><?= e((string) $activeProject['status']) ?></span>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-mark" aria-hidden="true">⌖</span>
                <strong>Tu siguiente paso empieza aquí</strong>
                <p>Selecciona un proyecto asignado para cargar el resumen de trabajo.</p>
            </div>
        <?php endif; ?>
    </section>

    <aside class="panel portfolio-panel">
        <div class="panel-heading">
            <div><p class="eyebrow">ASIGNACIONES</p><h2>Tu cartera</h2></div>
            <span class="count-badge"><?= count($allowedProjects) ?></span>
        </div>
        <?php if ($allowedProjects !== []): ?>
            <div class="portfolio-list">
                <?php foreach ($allowedProjects as $project): ?>
                    <div class="portfolio-row">
                        <span class="portfolio-symbol"><?= e(strtoupper(substr((string) $project['name'], 0, 1))) ?></span>
                        <span class="portfolio-copy"><strong><?= e((string) $project['name']) ?></strong><small><?= e((string) $project['client']) ?></small></span>
                        <span class="portfolio-arrow" aria-hidden="true">↗</span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state empty-state-small">
                <p>Las asignaciones aparecerán aquí cuando completes la lógica indicada.</p>
            </div>
        <?php endif; ?>
        <div class="portfolio-note"><span class="note-line"></span><span>El servidor debe validar cada selección.</span></div>
    </aside>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
