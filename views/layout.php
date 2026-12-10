<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiTienda</title>
    <link rel="stylesheet" href="<?= url('/css/estilos.css') ?>">
</head>
<body>
    <header class="barra">
        <a class="marca" href="<?= url('/') ?>">MiTienda</a>
        <nav>
            <a href="<?= url('/') ?>">Inicio</a>
            <a href="<?= url('/categorias') ?>">Categorías</a>
            <a href="<?= url('/movimientos') ?>">Movimientos</a>
            <!-- TODO (práctica): agrega aquí el enlace a Productos -->
        </nav>
    </header>

    <main class="contenedor">
        <?php $mensaje = flash(); ?>
        <?php if ($mensaje): ?>
            <p class="aviso aviso-<?= e($mensaje['tipo']) ?>"><?= e($mensaje['texto']) ?></p>
        <?php endif; ?>

        <?= $contenido ?>
    </main>

    <footer class="pie">Programación Web Avanzada · DSHI-413 · ISTG</footer>
</body>
</html>
