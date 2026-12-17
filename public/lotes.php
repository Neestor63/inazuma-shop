<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

exigir_sesion();
$productos = (new Catalogo(bd()))->todos();
$error = false;

if (es_envio_valido()) {
    $producto = $productos[(int) ($_POST['id'] ?? 0)] ?? null;
    $cantidad = (int) filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    if ($producto !== null && $cantidad >= 1 && $cantidad <= Lote::MAXIMO) {
        $_SESSION['lotes'][] = new Lote($producto['nombre'], (float) $producto['precio'], $cantidad);
        redirigir('/lotes.php');
    }
    $error = true;
}

/** @var Lote[] $lotes */
$lotes = $_SESSION['lotes'] ?? [];
$total = array_sum(array_map(static fn (Lote $lote): float => $lote->importe(), $lotes));

$titulo = t('lotes');
require RAIZ . '/plantillas/cabecera.php';
?>
<section class="panel">
    <h1><?= e(t('lotes')) ?></h1>
    <p><?= e(t('lotes_ayuda')) ?></p>
    <?php if ($error): ?><p class="error" role="alert"><?= e(t('error_datos')) ?></p><?php endif ?>
    <form method="post" class="en-fila">
        <?= campo_csrf() ?>
        <label><?= e(t('producto')) ?>
            <select name="id">
                <?php foreach ($productos as $id => $producto): ?>
                    <option value="<?= $id ?>"><?= e($producto['nombre']) ?> (<?= precio((float) $producto['precio']) ?>)</option>
                <?php endforeach ?>
            </select>
        </label>
        <label><?= e(t('cantidad')) ?> <input type="number" name="cantidad" min="1" max="<?= Lote::MAXIMO ?>" value="5" required></label>
        <button class="boton"><?= e(t('crear_lote')) ?></button>
    </form>
    <?php if ($lotes !== []): ?>
        <div class="tabla"><table>
            <thead><tr><th><?= e(t('producto')) ?></th><th><?= e(t('cantidad')) ?></th><th><?= e(t('descuento')) ?></th><th><?= e(t('total')) ?></th></tr></thead>
            <tbody>
                <?php foreach ($lotes as $lote): ?>
                    <tr><td><?= e($lote->juego) ?></td><td><?= $lote->cantidad ?></td><td><?= round($lote->descuento() * 100) ?> %</td><td><?= precio($lote->importe()) ?></td></tr>
                <?php endforeach ?>
            </tbody>
        </table></div>
        <p class="total"><?= e(t('total')) ?>: <?= precio((float) $total) ?></p>
    <?php endif ?>
</section>
<?php require RAIZ . '/plantillas/pie.php';
