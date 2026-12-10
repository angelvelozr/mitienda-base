<?php

namespace App\Controllers;

use App\Models\Categoria;
use App\Models\Movimiento;

class InicioController
{
    // GET /
    public function index(): void
    {
        // Esta consulta también sirve para comprobar que la conexión a la base funciona.
        $totalCategorias = count(Categoria::todas());
        $totalMovimientos = count(Movimiento::todas());
        vista('inicio', ['totalCategorias' => $totalCategorias, 'totalMovimientos' => $totalMovimientos]);
    }
}
