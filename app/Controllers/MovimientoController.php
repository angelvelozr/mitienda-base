<?php

namespace App\Controllers;

use App\Models\Movimiento;
use PDOException;

// CONTROLADOR: recibe la petición, pide datos al modelo y elige qué vista mostrar.
class MovimientoController
{
    // GET /movimientos
    public function index(): void
    {
        $movimientos = Movimiento::todas();
        vista('movimientos/index', ['movimientos' => $movimientos]);
    }

    // GET /movimientos/crear
    public function crear(): void
    {
        vista('movimientos/crear', ['nombre' => '', 'errores' => []]);
    }

    // POST /movimientos
    public function guardar(): void
    {
        $producto_id = (int) ($_POST['producto_id'] ?? 0);
        $tipo = trim($_POST['tipo'] ?? '');
        $cantidad = (int) ($_POST['cantidad'] ?? 0);
        $fecha = trim($_POST['fecha'] ?? '');

        $errores = $this->validar($producto_id, $tipo, $cantidad);

        if (empty($errores)) {
            try {
                Movimiento::crear($producto_id, $tipo, $cantidad, $fecha);
                flash('Movimiento creado correctamente.');
                redirigir('/movimientos');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'El producto indicado no existe.';
            }
        }

        vista('movimientos/crear', ['producto_id' => $producto_id, 'tipo' => $tipo, 'cantidad' => $cantidad, 'fecha' => $fecha, 'errores' => $errores]);
    }

    // GET /movimientos/editar?id=1
    public function editar(): void
    {
        $Movimiento = Movimiento::buscar((int) ($_GET['id'] ?? 0));

        if ($Movimiento === null) {
            noEncontrado();
            return;
        }

        vista('movimientos/editar', ['movimiento' => $Movimiento, 'errores' => []]);
    }

    // POST /movimientos/actualizar
    public function actualizar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $producto_id = (int) ($_POST['producto_id'] ?? 0);
        $tipo = trim($_POST['tipo'] ?? '');
        $cantidad = (int) ($_POST['cantidad'] ?? 0);
        $fecha = trim($_POST['fecha'] ?? '');

        if (Movimiento::buscar($id) === null) {
            noEncontrado();
            return;
        }

        $errores = $this->validar($producto_id, $tipo, $cantidad);

        if (empty($errores)) {
            try {
                Movimiento::actualizar($id, $producto_id, $tipo, $cantidad, $fecha);
                flash('Movimiento actualizado correctamente.');
                redirigir('/movimientos');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'El producto indicado no existe.';
            }
        }

        vista('movimientos/editar', ['movimiento' => ['id' => $id, 'producto_id' => $producto_id, 'tipo' => $tipo, 'cantidad' => $cantidad, 'fecha' => $fecha], 'errores' => $errores]);
    }

    // POST /movimientos/eliminar
    public function eliminar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        Movimiento::eliminar($id);
        flash('Movimiento eliminado correctamente.');

        redirigir('/movimientos');
    }

    // Reglas de validación (siempre en el servidor)
    private function validar(int $producto_id, string $tipo, int $cantidad): array
    {
        $errores = [];

        if ($producto_id <= 0) {
            $errores[] = 'Debes indicar el producto del movimiento.';
        }

        // La columna "tipo" es un ENUM('entrada', 'salida'): cualquier otro valor lo rechaza la BD.
        if ($tipo === '') {
            $errores[] = 'El tipo es obligatorio.';
        } elseif (!in_array($tipo, ['entrada', 'salida'], true)) {
            $errores[] = 'El tipo debe ser entrada o salida.';
        }

        if ($cantidad <= 0) {
            $errores[] = 'La cantidad debe ser mayor que cero.';
        }

        return $errores;
    }
}
