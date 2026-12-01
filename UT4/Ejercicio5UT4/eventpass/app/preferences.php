<?php

declare(strict_types=1);

function getPreferences(): array
{
    $temasPermitidos = ['claro', 'oscuro'];
    $tamanosPermitidos = ['normal', 'compacto'];

    $theme = $_COOKIE['theme'] ?? 'claro';
    $size = $_COOKIE['size'] ?? 'normal';

    if (!in_array($theme, $temasPermitidos, true)) {
        $theme = 'claro';
    }

    if (!in_array($size, $tamanosPermitidos, true)) {
        $size = 'normal';
    }

    return [
        'theme' => $theme,
        'size' => $size,
    ];
}