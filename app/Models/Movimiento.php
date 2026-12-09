<?php

namespace App\Models;

use App\Core\Database;

// MODELO: todo lo que tiene que ver con la tabla "movimientos".
class Movimiento
{
    public static function todas(): array
    {
        $sql = 'SELECT id, producto_id, tipo, cantidad, fecha FROM movimientos ORDER BY fecha DESC';
        return Database::conexion()->query($sql)->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $consulta = Database::conexion()->prepare('SELECT id, producto_id, tipo, cantidad, fecha FROM movimientos WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }

    public static function crear(int $producto_id, string $tipo, int $cantidad, string $fecha): int
    {
        $consulta = Database::conexion()->prepare('INSERT INTO movimientos (producto_id, tipo, cantidad, fecha) VALUES (?, ?, ?, ?)');
        $consulta->execute([$producto_id, $tipo, $cantidad, $fecha]);
        return (int) Database::conexion()->lastInsertId();
    }

    public static function actualizar(int $id, int $producto_id, string $tipo, int $cantidad, string $fecha): void
    {
        $consulta = Database::conexion()->prepare('UPDATE movimientos SET producto_id = ?, tipo = ?, cantidad = ?, fecha = ? WHERE id = ?');
        $consulta->execute([$producto_id, $tipo, $cantidad, $fecha, $id]);
    }

    public static function eliminar(int $id): void
    {
        $consulta = Database::conexion()->prepare('DELETE FROM movimientos WHERE id = ?');
        $consulta->execute([$id]);
    }

    // ¿Cuántos movimientos usan este producto? (no se puede borrar si tiene movimientos)
    public static function contarMovimientos(int $id): int
    {
        $consulta = Database::conexion()->prepare('SELECT COUNT(*) FROM movimientos WHERE producto_id = ?');
        $consulta->execute([$id]);
        return (int) $consulta->fetchColumn();
    }
}
