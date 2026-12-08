<h1>Nueva categoría</h1>

<?php require BASE_PATH . '/views/parciales/errores.php'; ?>

<form method="post" action="<?= url('/categorias') ?>" class="formulario">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" maxlength="80" required>

    <div class="botones">
        <button type="submit" class="boton">Guardar</button>
        <a href="<?= url('/categorias') ?>">Cancelar</a>
    </div>
</form>
