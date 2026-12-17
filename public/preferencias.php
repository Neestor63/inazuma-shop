<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

exigir_sesion();
if (es_envio_valido()) {
    Preferencias::guardar($_POST);
    redirigir('/preferencias.php');
}

$campos = [
    'idioma' => ['es' => 'Español', 'en' => 'English'],
    'tema' => ['claro' => t('claro'), 'oscuro' => t('oscuro')],
    'fuente' => ['normal' => 'Normal', 'inazuma' => 'Inazuma'],
];
$titulo = t('preferencias');
require RAIZ . '/plantillas/cabecera.php';
?>
<section class="panel estrecho">
    <h1><?= e(t('preferencias')) ?></h1>
    <form method="post" class="apilado">
        <?= campo_csrf() ?>
        <?php foreach ($campos as $nombre => $opciones): ?>
            <label><?= e(t($nombre)) ?>
                <select name="<?= $nombre ?>">
                    <?php foreach ($opciones as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= Preferencias::actual($nombre) === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
        <?php endforeach ?>
        <button class="boton"><?= e(t('guardar')) ?></button>
    </form>
</section>
<?php require RAIZ . '/plantillas/pie.php';
