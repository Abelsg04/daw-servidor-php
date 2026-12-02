<?php

$viewMode = in_array($viewMode ?? 'comfortable', ['comfortable', 'compact'], true)
    ? ($viewMode ?? 'comfortable')
    : 'comfortable';
$navUser = is_array($user ?? null) ? $user : currentUser();
$displayName = is_array($navUser) ? (string) $navUser['name'] : 'Acceso de equipo';
$roleLabel = is_array($navUser) ? strtoupper((string) $navUser['role']) : 'PORTAL INTERNO';
$initial = is_array($navUser) ? strtoupper(substr((string) $navUser['name'], 0, 1)) : 'V';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e((string) ($pageTitle ?? 'Portal')) ?> · Vertexia Consulting</title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>
<body class="view-<?= e($viewMode) ?>">
<div class="app-layout">
    <aside class="sidebar">
        <a class="brand" href="/" aria-label="Vertexia Consulting, inicio">
            <span class="brand-mark">V</span>
            <span class="brand-word">vertexia<span>CONSULTING</span></span>
        </a>

        <p class="sidebar-caption">WORKSPACE <span>•</span> MADRID</p>
        <nav class="side-nav" aria-label="Navegación principal">
            <a class="side-link <?= ($activeNav ?? '') === 'home' ? 'is-active' : '' ?>" href="/">
                <span class="nav-icon nav-icon-grid" aria-hidden="true"></span>
                <span>Inicio</span>
            </a>
            <a class="side-link <?= ($activeNav ?? '') === 'dashboard' ? 'is-active' : '' ?>" href="/dashboard.php">
                <span class="nav-icon nav-icon-chart" aria-hidden="true"></span>
                <span>Proyectos</span>
            </a>
            <?php if (is_array($navUser) && ($navUser['role'] ?? '') === 'manager'): ?>
                <a class="side-link <?= ($activeNav ?? '') === 'approve' ? 'is-active' : '' ?>" href="/approve.php">
                    <span class="nav-icon nav-icon-check" aria-hidden="true"></span>
                    <span>Partes de horas</span>
                </a>
            <?php endif; ?>
            <a class="side-link <?= ($activeNav ?? '') === 'preferences' ? 'is-active' : '' ?>" href="/preferences.php">
                <span class="nav-icon nav-icon-sliders" aria-hidden="true"></span>
                <span>Preferencias</span>
            </a>
        </nav>

        <div class="sidebar-spacer"></div>

        <div class="sidebar-callout">
            <span class="callout-index">01</span>
            <div>
                <strong>Un espacio, varios proyectos</strong>
                <p>Consulta el contexto asignado a cada persona.</p>
            </div>
        </div>

        <div class="sidebar-profile">
            <span class="avatar"><?= e($initial) ?></span>
            <span class="profile-copy">
                <strong><?= e($displayName) ?></strong>
                <small><?= e($roleLabel) ?></small>
            </span>
        </div>
        <?php if (is_array($navUser)): ?>
            <form class="sidebar-exit" method="post" action="/logout.php">
                <button class="logout-link" type="submit">
                    <span aria-hidden="true">↗</span> Cerrar sesión
                </button>
            </form>
        <?php else: ?>
            <a class="sidebar-exit login-link" href="/login.php">
                <span aria-hidden="true">↗</span> Acceder al portal
            </a>
        <?php endif; ?>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <div class="breadcrumb">
                <span class="breadcrumb-mark"></span>
                <span>PLATAFORMA DE PROYECTOS</span>
                <span class="breadcrumb-divider">/</span>
                <span><?= e(strtoupper((string) ($sectionLabel ?? 'GENERAL'))) ?></span>
            </div>
            <div class="topbar-meta">
                <span class="live-dot"></span>
                <span>ENTORNO DE PRÁCTICA</span>
            </div>
        </header>

        <main class="main-content">
            <section class="page-heading">
                <div>
                    <p class="eyebrow"><?= e(strtoupper((string) ($sectionLabel ?? 'GENERAL'))) ?></p>
                    <h1><?= e((string) ($pageTitle ?? 'Portal de proyectos')) ?></h1>
                    <?php if (!empty($pageDescription)): ?>
                        <p class="page-description"><?= e((string) $pageDescription) ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($headingActionLabel) && !empty($headingActionHref)): ?>
                    <a class="button button-primary" href="<?= e((string) $headingActionHref) ?>">
                        <?= e((string) $headingActionLabel) ?><span aria-hidden="true">→</span>
                    </a>
                <?php endif; ?>
            </section>
