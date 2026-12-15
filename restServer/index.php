<?php

/*
 * Selector de backend REST.
 *
 * 'auto' -> CodeIgniter 4 en PHP >= 8.2, CodeIgniter 3 en PHP < 8.2.
 * 'ci3'  -> Fuerza CodeIgniter 3 (URLs legacy: index.php/Consultas/...).
 * 'ci4'  -> Fuerza CodeIgniter 4.
 *
 * Cambia solo esta variable si necesitas forzar un backend.
 */
$restServerBackend = 'auto';

$restServerBackend = strtolower($restServerBackend);

if ($restServerBackend === 'auto') {
    $restServerBackend = version_compare(PHP_VERSION, '8.2', '>=') ? 'ci4' : 'ci3';
}

require __DIR__ . ($restServerBackend === 'ci4' ? '/index_ci4.php' : '/index_ci3.php');
