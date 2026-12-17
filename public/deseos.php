<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

exigir_sesion();
$productos = (new Catalogo(bd()))->todos();

if (es_envio_valido()) {
    $id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (isset($productos[$id])) {
        ListaDeseos::alternar($id);
    }
    redirigir('/deseos.php');
}

$guardados = array_intersect_key($productos, array_flip(ListaDeseos::ids()));
$titulo = t('deseos');
require RAIZ . '/plantillas/cabecera.php';
?>
<h1><?= e(t('deseos')) ?></h1>
<?php if ($guardados === []): ?>
    <p class="panel"><?= e(t('deseos_vacia')) ?></p>
<?php else: ?>
    <div class="catalogo">
        <?php foreach ($guardados as $id => $producto): ?>
            <article class="producto">
                <img src="/assets/img/<?= e($producto['imagen']) ?>" alt="">
                <h2><?= e($producto['nombre']) ?></h2>
                <p class="precio"><?= precio((float) $producto['precio']) ?></p>
                <form method="post"><?= campo_csrf() ?><button class="enlace" name="id" value="<?= $id ?>"><?= e(t('quitar_deseo')) ?></button></form>
            </article>
        <?php endforeach ?>
    </div>
<?php endif;
require RAIZ . '/plantillas/pie.php';
