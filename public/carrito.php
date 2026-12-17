<?php
declare(strict_types=1);

require __DIR__ . '/../src/arranque.php';

exigir_sesion();
$titulo = t('carrito');
require RAIZ . '/plantillas/cabecera.php';
?>
<section class="panel">
    <h1><?= e(t('carrito')) ?></h1>
    <p id="vacio" hidden><?= e(t('carrito_vacio')) ?></p>
    <div id="contenido" hidden>
        <div class="tabla"><table>
            <thead><tr><th><?= e(t('producto')) ?></th><th><?= e(t('precio')) ?></th><th><?= e(t('cantidad')) ?></th><th><?= e(t('total')) ?></th><th></th></tr></thead>
            <tbody id="lineas"></tbody>
        </table></div>
        <p class="total"><?= e(t('total')) ?>: <span id="total"></span></p>
        <button type="button" class="enlace" id="vaciar"><?= e(t('vaciar')) ?></button>
    </div>
</section>
<template id="plantilla-linea">
    <tr>
        <td data-campo="nombre"></td>
        <td data-campo="precio"></td>
        <td><input type="number" min="1" max="99" aria-label="<?= e(t('cantidad')) ?>"></td>
        <td data-campo="importe"></td>
        <td><button type="button" class="enlace"><?= e(t('quitar')) ?></button></td>
    </tr>
</template>
<script type="module" src="/assets/js/pagina-carrito.js"></script>
<?php require RAIZ . '/plantillas/pie.php';
