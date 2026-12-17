<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

if (es_envio_valido()) {
    $_SESSION = [];
    session_destroy();
}
redirigir('/login.php');
