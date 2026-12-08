<?php

namespace App\Models;

use App\Core\Database;

// MODELO: todo lo que tiene que ver con la tabla "categorias".
class Categoria
{
    public static function todas(): array
    {
        $sql = 'SELECT id, nombre FROM categorias ORDER BY nombre';
        return Database::conexion()->query($sql)->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $consulta = Database::conexion()->prepare('SELECT id, nombre FROM categorias WHERE id = ?');
        $consulta->execute([$id]);
        return $consulta->fetch() ?: null;
    }

    public static function crear(string $nombre): int
    {
        $consulta = Database::conexion()->prepare('INSERT INTO categorias (nombre) VALUES (?)');
        $consulta->execute([$nombre]);
        return (int) Database::conexion()->lastInsertId();
    }

    public static function actualizar(int $id, string $nombre): void
    {
        $consulta = Database::conexion()->prepare('UPDATE categorias SET nombre = ? WHERE id = ?');
        $consulta->execute([$nombre, $id]);
    }

    public static function eliminar(int $id): void
    {
        $consulta = Database::conexion()->prepare('DELETE FROM categorias WHERE id = ?');
        $consulta->execute([$id]);
    }

    // ¿Cuántos productos usan esta categoría? (no se puede borrar si tiene productos)
    public static function contarProductos(int $id): int
    {
        $consulta = Database::conexion()->prepare('SELECT COUNT(*) FROM productos WHERE categoria_id = ?');
        $consulta->execute([$id]);
        return (int) $consulta->fetchColumn();
    }
}
