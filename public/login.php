<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

$error = false;
if (es_envio_valido()) {
    $consulta = bd()->prepare('SELECT id, nombre, contrasena, rol FROM usuarios WHERE nombre = ?');
    $consulta->execute([(string) ($_POST['usuario'] ?? '')]);
    $usuario = $consulta->fetch();

    if ($usuario !== false && password_verify((string) ($_POST['contrasena'] ?? ''), $usuario['contrasena'])) {
        session_regenerate_id(true);
        unset($usuario['contrasena']);
        $_SESSION['usuario'] = $usuario;
        redirigir('/index.php');
    }
    $error = true;
}

$titulo = t('entrar');
require RAIZ . '/plantillas/cabecera.php';
?>
<section class="panel estrecho">
    <h1><?= e(t('entrar')) ?></h1>
    <?php if ($error): ?><p class="error" role="alert"><?= e(t('error_login')) ?></p><?php endif ?>
    <form method="post" class="apilado">
        <?= campo_csrf() ?>
        <label><?= e(t('usuario')) ?> <input name="usuario" autocomplete="username" required></label>
        <label><?= e(t('contrasena')) ?> <input type="password" name="contrasena" autocomplete="current-password" required></label>
        <button class="boton"><?= e(t('entrar')) ?></button>
    </form>
</section>
<?php require RAIZ . '/plantillas/pie.php';
