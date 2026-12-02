<?php
require_once __DIR__ . '/../app/bootstrap.php';

$error = null;
$message = null;
$user = currentUser();
$activeProjectId = $_SESSION['active_project_id'] ?? null;
$visibleTimesheets = [];

// TODO EXAMEN: exige autenticación y rol manager en el servidor.
requireAuth();
requireRole('manager');
// TODO EXAMEN: procesa solo POST y valida el parte, su proyecto activo
// y su estado. La aprobación es simulada; no modifiques el array.

// TODO EXAMEN: lista únicamente partes asociados al proyecto activo.

$user = currentUser();
$pageTitle = 'Partes de horas';
$pageDescription = 'Revisa los registros asociados al proyecto activo.';
$sectionLabel = 'Revisión';
$activeNav = 'approve';
$viewMode = 'comfortable';

require __DIR__ . '/partials/header.php';
?>
<?php if ($error !== null): ?>
    <div class="alert alert-error" role="alert"><?= e((string) $error) ?></div>
<?php endif; ?>
<?php if ($message !== null): ?>
    <div class="alert alert-success" role="status"><?= e((string) $message) ?></div>
<?php endif; ?>

<section class="panel timesheet-panel">
    <div class="panel-heading">
        <div><p class="eyebrow">CONTROL DE TIEMPO</p><h2>Registros del proyecto</h2></div>
        <span class="status-pill status-neutral">Proyecto activo: <?= is_int($activeProjectId) ? e((string) $activeProjectId) : 'sin seleccionar' ?></span>
    </div>
    <p class="muted-copy">Los partes pendientes pueden revisarse desde el perfil manager. La confirmación no modifica los datos de prueba.</p>

    <?php if ($visibleTimesheets !== []): ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Parte</th><th>Consultor</th><th>Horas</th><th>Estado</th><th>Acción</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($visibleTimesheets as $timesheet): ?>
                        <tr>
                            <td><strong>#<?= e((string) $timesheet['id']) ?></strong></td>
                            <td><?= e((string) $timesheet['consultant']) ?></td>
                            <td><?= e((string) $timesheet['hours']) ?> h</td>
                            <td>
                                <?php if ($timesheet['status'] === 'pending'): ?>
                                    <span class="status-pill status-pending">Pendiente</span>
                                <?php else: ?>
                                    <span class="status-pill status-approved">Aprobado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($timesheet['status'] === 'pending'): ?>
                                    <form method="post" action="/approve.php">
                                        <input type="hidden" name="timesheet_id" value="<?= e((string) $timesheet['id']) ?>">
                                        <button class="button button-small button-primary" type="submit">Simular aprobación</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted-inline">Sin acciones</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <span class="empty-state-mark" aria-hidden="true">◷</span>
            <strong>No hay partes para mostrar</strong>
            <p>Selecciona primero un proyecto en el dashboard. La lista se completa al implementar la lógica marcada.</p>
        </div>
    <?php endif; ?>
    <div class="panel-footnote"><span class="live-dot"></span> SIMULACIÓN · LOS ARRAYS DE DATOS NO SE MODIFICAN</div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
