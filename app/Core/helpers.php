<?php
// Funciones de ayuda disponibles en toda la aplicación (Composer las carga con "files").

// Escapa texto antes de mostrarlo en HTML (evita ataques XSS).
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Construye una URL de la app: url('/categorias') → /categorias
function url(string $ruta): string
{
    return BASE_URL . $ruta;
}

// Muestra una vista dentro del layout general.
function vista(string $plantilla, array $datos = []): void
{
    extract($datos, EXTR_SKIP);            // ['categorias' => [...]] se convierte en $categorias
    ob_start();
    require BASE_PATH . "/views/{$plantilla}.php";
    $contenido = ob_get_clean();
    require BASE_PATH . '/views/layout.php';
}

// Redirige a otra ruta (patrón POST → redirección → GET).
function redirigir(string $ruta): never
{
    header('Location: ' . url($ruta));
    exit;
}

// Guarda un mensaje para la siguiente página, o lo devuelve y lo borra.
function flash(?string $mensaje = null, string $tipo = 'ok'): ?array
{
    if ($mensaje !== null) {
        $_SESSION['flash'] = ['texto' => $mensaje, 'tipo' => $tipo];
        return null;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Responde con la página 404.
function noEncontrado(): void
{
    http_response_code(404);
    vista('404');
}
