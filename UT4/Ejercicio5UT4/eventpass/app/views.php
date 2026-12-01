<?php
declare(strict_types=1);

function render(string $page, array $data = [], string $title = 'EventPass'): void
{
    $prefs = getPreferences();
    $user = currentUser();

    extract($data);

    ob_start();
    require __DIR__ . '/../views/pages/' . $page . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/../views/layout/base.php';
}