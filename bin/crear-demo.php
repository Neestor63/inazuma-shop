<?php
declare(strict_types=1);

// Crea dos cuentas de prueba para desarrollo. No usar en producción.

require __DIR__ . '/../src/arranque.php';

$consulta = bd()->prepare('INSERT IGNORE INTO usuarios (nombre, contrasena, rol) VALUES (?, ?, ?)');
foreach (['capitan' => 'admin', 'jugador' => 'cliente'] as $nombre => $rol) {
    $consulta->execute([$nombre, password_hash('demo-inazuma', PASSWORD_DEFAULT), $rol]);
}
