<?php

namespace App\Controllers;

use App\Models\Categoria;

class InicioController
{
    // GET /
    public function index(): void
    {
        // Esta consulta también sirve para comprobar que la conexión a la base funciona.
        $totalCategorias = count(Categoria::todas());
        vista('inicio', ['totalCategorias' => $totalCategorias]);
    }
}
