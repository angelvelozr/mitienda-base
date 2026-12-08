<div class="encabezado">
    <h1>Categorías</h1>
    <a class="boton" href="<?= url('/categorias/crear') ?>">+ Nueva categoría</a>
</div>

<?php if (empty($categorias)): ?>
    <p>Aún no hay categorías registradas.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= $categoria['id'] ?></td>
                    <td><?= e($categoria['nombre']) ?></td>
                    <td class="acciones">
                        <a href="<?= url('/categorias/editar?id=' . $categoria['id']) ?>">Editar</a>
                        <form method="post" action="<?= url('/categorias/eliminar') ?>"
                              onsubmit="return confirm('¿Eliminar esta categoría?')">
                            <input type="hidden" name="id" value="<?= $categoria['id'] ?>">
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
