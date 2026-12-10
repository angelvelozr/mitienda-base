<h1>Bienvenido a MiTienda</h1>
<p>Sistema de inventario construido con PHP y el patrón MVC.</p>

<div class="tarjetas">
    <a class="tarjeta" href="<?= url('/categorias') ?>">
        <strong><?= $totalCategorias ?></strong>
        <span>Categorías</span>
    </a>
</div>
<div class="tarjetas">
    <a class="tarjeta" href="<?= url('/movimientos') ?>">
        <strong><?= $totalMovimientos ?></strong>
        <span>Movimientos</span>
    </a>
</div>


<p class="nota">Si ves este número, la conexión a la base de datos funciona. ✔</p>