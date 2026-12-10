<div class="encabezado">
    <h1>movimientos</h1>
    <a class="boton" href="<?= url('/movimientos/crear') ?>">+ Nuevo movimiento</a>
</div>

<?php if (empty($movimientos)): ?>
    <p>Aún no hay movimientos registrados.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Producto_ID</th> <th>Tipo</th><th>Cantidad</th><th>Fecha</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($movimientos as $movimiento): ?>
                <tr>
                    <td><?= $movimiento['id'] ?></td>
                    <td><?= e($movimiento['producto_id']) ?></td>
                    <td><?= e($movimiento['tipo']) ?></td>
                    <td><?= e($movimiento['cantidad']) ?></td>
                    <td><?= e($movimiento['fecha']) ?></td>
                    <td class="acciones">
                        <a href="<?= url('/movimientos/editar?id=' . $movimiento['id']) ?>">Editar</a>
                        <form method="post" action="<?= url('/movimientos/eliminar') ?>"
                              onsubmit="return confirm('¿Eliminar este movimiento?')">
                            <input type="hidden" name="id" value="<?= $movimiento   ['id'] ?>">
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
