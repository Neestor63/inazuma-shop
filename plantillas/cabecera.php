<?php
/** @var string $titulo */
$sesion = $_SESSION['usuario'] ?? null;
$menu = [
    '/index.php' => 'tienda', '/deseos.php' => 'deseos', '/carrito.php' => 'carrito',
    '/lotes.php' => 'lotes', '/preferencias.php' => 'preferencias',
];
?>
<!DOCTYPE html>
<html lang="<?= Preferencias::actual('idioma') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf" content="<?= e(token_csrf()) ?>">
    <title><?= e($titulo) ?> · Inazuma Shop</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bangers&family=Roboto:wght@400;700;900&display=swap">
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body class="tema-<?= Preferencias::actual('tema') ?> fuente-<?= Preferencias::actual('fuente') ?>">
<header class="cabecera">
    <a class="logo" href="/index.php">Inazuma Shop</a>
    <?php if ($sesion !== null): ?>
        <nav>
            <?php foreach ($menu as $ruta => $clave): ?>
                <a href="<?= $ruta ?>" <?= $_SERVER['SCRIPT_NAME'] === $ruta ? 'aria-current="page"' : '' ?>><?= e(t($clave)) ?></a>
            <?php endforeach ?>
        </nav>
        <form method="post" action="/logout.php"><?= campo_csrf() ?><button class="enlace"><?= e(t('salir')) ?></button></form>
    <?php endif ?>
</header>
<main>
