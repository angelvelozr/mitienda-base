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

        $errores = $this->validar($tipo);

        if (empty($errores)) {
            try {
                Movimiento::crear($producto_id, $tipo, $cantidad, $fecha);
                flash('Movimiento creado correctamente.');
                redirigir('/movimientos');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'Ya existe un movimiento con ese tipo.';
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

        vista('movimientos/editar', ['Movimiento' => $Movimiento, 'errores' => []]);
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

        $errores = $this->validar($tipo);

        if (empty($errores)) {
            try {
                Movimiento::actualizar($id, $producto_id, $tipo, $cantidad, $fecha);
                flash('Movimiento actualizado correctamente.');
                redirigir('/movimientos');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errores[] = 'Ya existe un movimiento con ese tipo .';
            }
        }

        vista('movimientos/editar', ['Movimiento' => ['id' => $id, 'producto_id' => $producto_id, 'tipo' => $tipo, 'cantidad' => $cantidad, 'fecha' => $fecha], 'errores' => $errores]);
    }

    // POST /movimientos/eliminar
    public function eliminar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if (Movimiento::contarMovimientos($id) > 0) {
            flash('No se puede eliminar: el movimiento tiene productos.', 'error');
        } else {
            Movimiento::eliminar($id);
            flash('Movimiento eliminado correctamente.');
        }

        redirigir('/movimientos');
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
