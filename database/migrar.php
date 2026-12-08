<?php
// Ejecuta las migraciones pendientes, en orden.
// Uso (desde la carpeta del proyecto):  php database/migrar.php

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';

use App\Core\Database;

$config = require BASE_PATH . '/config/config.php';
$db = $config['db'];

try {
    // 1. Crear la base de datos si todavía no existe
    if (!isset($db['dsn'])) {
        $servidor = new PDO("mysql:host={$db['host']};port={$db['port']};charset=utf8mb4", $db['usuario'], $db['clave']);
        $servidor->exec("CREATE DATABASE IF NOT EXISTS `{$db['nombre']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    $pdo = Database::conexion();

    // 2. Tabla que recuerda qué migraciones ya se aplicaron
    $pdo->exec('CREATE TABLE IF NOT EXISTS migraciones (
        archivo VARCHAR(190) PRIMARY KEY,
        ejecutada_en DATETIME DEFAULT CURRENT_TIMESTAMP
    )');
    $aplicadas = $pdo->query('SELECT archivo FROM migraciones')->fetchAll(PDO::FETCH_COLUMN);

    // 3. Recorrer los archivos .sql en orden (001, 002, 003...)
    $archivos = glob(__DIR__ . '/migraciones/*.sql');
    sort($archivos);

    foreach ($archivos as $ruta) {
        $archivo = basename($ruta);

        if (in_array($archivo, $aplicadas, true)) {
            echo "  ya aplicada: {$archivo}\n";
            continue;
        }

        $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents($ruta)); // quita comentarios
        foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $sentencia) {
            if (trim($sentencia) !== '') {
                $pdo->exec($sentencia);
            }
        }

        $pdo->prepare('INSERT INTO migraciones (archivo) VALUES (?)')->execute([$archivo]);
        echo "  aplicada:    {$archivo}\n";
    }

    echo "Listo. La base de datos está al día.\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "¿Está MySQL encendido en el panel de XAMPP?\n";
    exit(1);
}
