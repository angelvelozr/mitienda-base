<h1>Editar categoría</h1>

<?php require BASE_PATH . '/views/parciales/errores.php'; ?>

<form method="post" action="<?= url('/categorias/actualizar') ?>" class="formulario">
    <input type="hidden" name="id" value="<?= $categoria['id'] ?>">

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="<?= e($categoria['nombre']) ?>" maxlength="80" required>

    <div class="botones">
        <button type="submit" class="boton">Guardar cambios</button>
        <a href="<?= url('/categorias') ?>">Cancelar</a>
    </div>
</form>
