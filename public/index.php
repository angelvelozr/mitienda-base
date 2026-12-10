<?php
// Controlador frontal: TODAS las peticiones entran por este archivo.

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';

use App\Core\Router;
use App\Controllers\InicioController;
use App\Controllers\CategoriaController;
use App\Controllers\MovimientoController;

session_start();

// Si la app vive en una subcarpeta (por ejemplo, en htdocs de XAMPP), la detectamos aquí.
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// ---------- Tabla de rutas ----------
$router = new Router();

$router->get('/', [InicioController::class, 'index']);

$router->get('/categorias', [CategoriaController::class, 'index']);
$router->get('/categorias/crear', [CategoriaController::class, 'crear']);
$router->post('/categorias', [CategoriaController::class, 'guardar']);
$router->get('/categorias/editar', [CategoriaController::class, 'editar']);
$router->post('/categorias/actualizar', [CategoriaController::class, 'actualizar']);
$router->post('/categorias/eliminar', [CategoriaController::class, 'eliminar']);

$router->get('/movimientos', [MovimientoController::class, 'index']);
$router->get('/movimientos/crear', [MovimientoController::class, 'crear']);
$router->post('/movimientos', [MovimientoController::class, 'guardar']);
$router->get('/movimientos/editar', [MovimientoController::class, 'editar']);
$router->post('/movimientos/actualizar', [MovimientoController::class, 'actualizar']);
$router->post('/movimientos/eliminar', [MovimientoController::class, 'eliminar']);

// TODO (práctica experimental): agrega aquí las rutas de productos.

// ---------- Atender la petición ----------
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (BASE_URL !== '' && str_starts_with($ruta, BASE_URL)) {
    $ruta = substr($ruta, strlen(BASE_URL));
}
$ruta = '/' . trim($ruta, '/');

try {
    $router->despachar($_SERVER['REQUEST_METHOD'], $ruta);
} catch (PDOException $e) {
    http_response_code(500);
    vista('error', ['mensaje' => $e->getMessage()]);
}
