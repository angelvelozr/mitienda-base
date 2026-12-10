<h1>Nuevo movimiento</h1>

<?php require BASE_PATH . '/views/parciales/errores.php'; ?>

<form method="post" action="<?= url('/movimientos') ?>" class="formulario">
    <label for="producto_id">Producto ID</label>
    <input type="number" id="producto_id" name="producto_id" value="<?= e($producto_id) ?>" maxlength="80" required>

    <label for="tipo">Tipo</label>
    <select id="tipo" name="tipo" required>
        <option value="">Seleccione un tipo</option>
        <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Entrada</option>
        <option value="salida" <?= $tipo === 'salida' ? 'selected' : '' ?>>Salida</option>
    </select>

    <label for="cantidad">Cantidad</label>
    <input type="number" id="cantidad" name="cantidad" value="<?= e($cantidad) ?>" maxlength="80" required>

    <label for="fecha">Fecha</label>
    <input type="date" id="fecha" name="fecha" value="<?= e($fecha) ?>" maxlength="80" required>

    <div class="botones">
        <button type="submit" class="boton">Guardar</button>
        <a href="<?= url('/movimientos') ?>">Cancelar</a>
    </div>
</form>
