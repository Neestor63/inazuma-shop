<?php
declare(strict_types=1);

// Arranque común a todas las páginas.

const RAIZ = __DIR__ . '/..';

spl_autoload_register(static function (string $clase): void {
    $archivo = __DIR__ . '/' . $clase . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

require __DIR__ . '/ayudas.php';

ini_set('display_errors', '0');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
