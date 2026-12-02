<?php
require_once __DIR__ . '/../app/bootstrap.php';

$user = currentUser();
$pageTitle = 'Proyectos que avanzan';
$pageDescription = 'Una vista de trabajo clara para los equipos de Vertexia Consulting.';
$sectionLabel = 'Workspace';
$activeNav = 'home';
$viewMode = 'comfortable';

require __DIR__ . '/partials/header.php';
?>
<section class="welcome-hero">
    <div class="hero-copy">
        <p class="hero-kicker"><span></span> OPERACIONES · ESPAÑA</p>
        <h2>Una vista clara.<br><em>Mejor colaboración.</em></h2>
        <p class="hero-description">
            El espacio de trabajo de Vertexia para consultar proyectos, revisar avances
            y mantener cada tarea en su contexto.
        </p>
        <div class="hero-actions">
            <?php if (is_array($user)): ?>
                <a class="button button-light" href="/dashboard.php">Abrir mis proyectos <span aria-hidden="true">→</span></a>
            <?php else: ?>
                <a class="button button-light" href="/login.php">Iniciar sesión <span aria-hidden="true">→</span></a>
            <?php endif; ?>
            <a class="hero-text-link" href="/preferences.php">Configurar visualización</a>
        </div>
        <div class="hero-footnote"><span class="hero-footnote-line"></span> UN ESPACIO DE TRABAJO PARA CADA EQUIPO</div>
    </div>

    <div class="hero-visual" aria-hidden="true">
        <div class="visual-orbit orbit-one"></div>
        <div class="visual-orbit orbit-two"></div>
        <div class="visual-glow"></div>
        <div class="visual-panel">
            <div class="visual-panel-head"><span>PORTFOLIO</span><span class="visual-menu">•••</span></div>
            <div class="visual-total"><strong>03</strong><span>proyectos<br>en seguimiento</span></div>
            <div class="visual-chart">
                <span style="height:36%"></span><span style="height:51%"></span><span style="height:44%"></span>
                <span style="height:68%"></span><span style="height:57%"></span><span style="height:82%"></span>
                <span style="height:72%"></span><span style="height:94%"></span><span style="height:76%"></span>
            </div>
            <div class="visual-panel-foot"><span class="live-dot"></span> VISTA DE EQUIPO <span>Q4 · 2026</span></div>
        </div>
        <div class="floating-tag"><span class="floating-tag-icon">✓</span><span>Todo en contexto<small>Asignaciones claras</small></span></div>
        <div class="visual-index">V / 01</div>
    </div>
</section>

<section class="metric-grid" aria-label="Resumen del portal">
    <article class="metric-card">
        <span class="metric-label">PROYECTOS</span>
        <strong>03</strong>
        <small>En el entorno de trabajo</small>
    </article>
    <article class="metric-card">
        <span class="metric-label">PERFILES</span>
        <strong>02</strong>
        <small>Manager y consultant</small>
    </article>
    <article class="metric-card">
        <span class="metric-label">OPERACIONES</span>
        <strong>POST</strong>
        <small>Acciones con validación en servidor</small>
    </article>
    <article class="metric-card metric-card-accent">
        <span class="metric-label">MODO</span>
        <strong>Demo</strong>
        <small>Datos de ejemplo incluidos</small>
    </article>
</section>

<section class="home-bottom-grid">
    <article class="panel panel-welcome">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">EMPIEZA AQUÍ</p>
                <h2>Tu espacio de trabajo</h2>
            </div>
            <span class="round-icon" aria-hidden="true">↗</span>
        </div>
        <p class="muted-copy">Accede con una cuenta de prueba para ver los proyectos que corresponden a cada perfil.</p>
        <div class="inline-links">
            <a class="button button-primary" href="<?= is_array($user) ? '/dashboard.php' : '/login.php' ?>">
                <?= is_array($user) ? 'Ver proyectos' : 'Acceder al portal' ?><span aria-hidden="true">→</span>
            </a>
            <span class="quiet-note">Las cuentas están en el README.</span>
        </div>
    </article>

    <article class="panel panel-flow">
        <p class="eyebrow">FLUJO DE TRABAJO</p>
        <div class="flow-step"><span>01</span><div><strong>Accede</strong><small>Identidad de equipo</small></div></div>
        <div class="flow-step"><span>02</span><div><strong>Selecciona</strong><small>Proyecto asignado</small></div></div>
        <div class="flow-step"><span>03</span><div><strong>Revisa</strong><small>Partes del contexto activo</small></div></div>
    </article>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
