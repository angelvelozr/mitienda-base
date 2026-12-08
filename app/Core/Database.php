<?php

namespace App\Core;

use PDO;

// Abre UNA sola conexión a la base de datos y la reutiliza en toda la petición.
class Database
{
    private static ?PDO $conexion = null;

    public static function conexion(): PDO
    {
        if (self::$conexion === null) {
            $config = require BASE_PATH . '/config/config.php';
            $db = $config['db'];

            $dsn = $db['dsn']
                ?? "mysql:host={$db['host']};port={$db['port']};dbname={$db['nombre']};charset=utf8mb4";

            self::$conexion = new PDO($dsn, $db['usuario'] ?? null, $db['clave'] ?? null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglos asociativos
            ]);
        }

        return self::$conexion;
    }
}
