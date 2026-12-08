<?php

namespace App\Core;

// El enrutador decide qué controlador atiende cada petición (método + ruta).
class Router
{
    private array $rutas = [];

    public function get(string $ruta, array $accion): void
    {
        $this->rutas['GET'][$ruta] = $accion;
    }

    public function post(string $ruta, array $accion): void
    {
        $this->rutas['POST'][$ruta] = $accion;
    }

    public function despachar(string $metodo, string $ruta): void
    {
        $accion = $this->rutas[$metodo][$ruta] ?? null;

        if ($accion === null) {
            noEncontrado();
            return;
        }

        [$clase, $metodoDelControlador] = $accion;
        $controlador = new $clase();
        $controlador->$metodoDelControlador();
    }
}
