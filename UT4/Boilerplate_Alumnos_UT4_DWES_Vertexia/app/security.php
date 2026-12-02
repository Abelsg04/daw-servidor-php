<?php

declare(strict_types=1);

/**
 * Escapa texto dinámico para incluirlo en el cuerpo de un documento HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
