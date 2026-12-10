<h1>Editar movimiento</h1>

<?php require BASE_PATH . '/views/parciales/errores.php'; ?>

<form method="post" action="<?= url('/movimientos/actualizar') ?>" class="formulario">
    <input type="hidden" name="id" value="<?= $movimiento['id'] ?>">

    <label for="producto_id">Producto ID</label>
    <input type="number" id="producto_id" name="producto_id" value="<?= e($movimiento['producto_id']) ?>" maxlength="80" required>

    <label for="tipo">Tipo</label>
    <select id="tipo" name="tipo" required>
        <option value="">Seleccione un tipo</option>
        <option value="entrada" <?= $movimiento['tipo'] === 'entrada' ? 'selected' : '' ?>>Entrada</option>
        <option value="salida" <?= $movimiento['tipo'] === 'salida' ? 'selected' : '' ?>>Salida</option>
    </select>

    <label for="cantidad">Cantidad</label>
    <input type="number" id="cantidad" name="cantidad" value="<?= e($movimiento['cantidad']) ?>" maxlength="80" required>

    <label for="fecha">Fecha</label>
    <?php // La columna es DATETIME ("2026-12-09 00:00:00"); el input type="date" solo acepta "2026-12-09". ?>
    <input type="date" id="fecha" name="fecha" value="<?= e(substr($movimiento['fecha'], 0, 10)) ?>" maxlength="80" required>

    <div class="botones">
        <button type="submit" class="boton">Guardar cambios</button>
        <a href="<?= url('/movimientos') ?>">Cancelar</a>
    </div>
</form>
