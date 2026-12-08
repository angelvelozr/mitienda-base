<?php

namespace App\Controllers;

use App\Models\Categoria;
use PDOException;

// CONTROLADOR: recibe la petición, pide datos al modelo y elige qué vista mostrar.
class CategoriaController
{
    // GET /categorias
    public function index(): void
    {
        $categorias = Categoria::todas();
        vista('categorias/index', ['categorias' => $categorias]);
    }

    // GET /categorias/crear
    public function crear(): void
    {
        vista('categorias/crear', ['nombre' => '', 'errores' => []]);
    }

    // POST /categorias
    public function guardar(): void
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $errores = $this->validar($nombre);

        if (empty($errores)) {
            try {
                Categoria::crear($nombre);
                flash('Categoría creada correctamente.');
                redirigir('/categorias');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'Ya existe una categoría con ese nombre.';
            }
        }

        vista('categorias/crear', ['nombre' => $nombre, 'errores' => $errores]);
    }

    // GET /categorias/editar?id=1
    public function editar(): void
    {
        $categoria = Categoria::buscar((int) ($_GET['id'] ?? 0));

        if ($categoria === null) {
            noEncontrado();
            return;
        }

        vista('categorias/editar', ['categoria' => $categoria, 'errores' => []]);
    }

    // POST /categorias/actualizar
    public function actualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');

        if (Categoria::buscar($id) === null) {
            noEncontrado();
            return;
        }

        $errores = $this->validar($nombre);

        if (empty($errores)) {
            try {
                Categoria::actualizar($id, $nombre);
                flash('Categoría actualizada.');
                redirigir('/categorias');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'Ya existe una categoría con ese nombre.';
            }
        }

        vista('categorias/editar', ['categoria' => ['id' => $id, 'nombre' => $nombre], 'errores' => $errores]);
    }

    // POST /categorias/eliminar
    public function eliminar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if (Categoria::contarProductos($id) > 0) {
            flash('No se puede eliminar: la categoría tiene productos.', 'error');
        } else {
            Categoria::eliminar($id);
            flash('Categoría eliminada.');
        }

        redirigir('/categorias');
    }

    // Reglas de validación (siempre en el servidor)
    private function validar(string $nombre): array
    {
        $errores = [];
        if ($nombre === '') {
            $errores[] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($nombre) > 80) {
            $errores[] = 'El nombre no puede superar los 80 caracteres.';
        }
        return $errores;
    }
}
