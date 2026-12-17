<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

$usuario = exigir_sesion();
$productos = (new Catalogo(bd()))->todos();
$deseos = ListaDeseos::ids();

$titulo = t('tienda');
require RAIZ . '/plantillas/cabecera.php';
?>
<h1><?= e(t($usuario['rol'] === 'admin' ? 'hola_capitan' : 'hola')) ?>, <?= e($usuario['nombre']) ?></h1>
<p id="estado" class="estado" role="status"></p>

<div class="catalogo">
    <?php foreach ($productos as $id => $producto): ?>
        <article class="producto" data-id="<?= $id ?>" data-nombre="<?= e($producto['nombre']) ?>" data-precio="<?= e($producto['precio']) ?>">
            <img src="/assets/img/<?= e($producto['imagen']) ?>" alt="" loading="lazy">
            <p class="plataforma"><?= e($producto['plataforma']) ?></p>
            <h2><?= e($producto['nombre']) ?></h2>
            <p class="precio"><?= precio((float) $producto['precio']) ?></p>

            <div class="estrellas" role="group" aria-label="<?= e(t('valorar')) ?>">
                <?php for ($n = 1; $n <= 5; $n++): ?>
                    <button type="button" data-estrellas="<?= $n ?>" class="<?= $n <= round((float) $producto['media']) ? 'activa' : '' ?>" aria-label="<?= $n ?> / 5">★</button>
                <?php endfor ?>
                <span class="media"><?= $producto['votos'] > 0 ? e($producto['media']) . ' (' . $producto['votos'] . ')' : e(t('sin_votos')) ?></span>
            </div>

            <button type="button" class="boton" data-anadir><?= e(t('anadir')) ?></button>
            <form method="post" action="/deseos.php">
                <?= campo_csrf() ?>
                <button class="enlace" name="id" value="<?= $id ?>"><?= e(t(in_array($id, $deseos, true) ? 'quitar_deseo' : 'anadir_deseo')) ?></button>
            </form>
        </article>
    <?php endforeach ?>
</div>
<script type="module" src="/assets/js/tienda.js"></script>
<?php require RAIZ . '/plantillas/pie.php';
