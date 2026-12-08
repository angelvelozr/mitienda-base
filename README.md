# MiTienda · Código base (Unidad 2)

Sistema de inventario en PHP con arquitectura MVC. Programación Web Avanzada (DSHI-413) · ISTG.

## Requisitos

- XAMPP con PHP 8.3 (MySQL encendido en el panel).
- Composer (opcional: la carpeta `vendor/` ya viene incluida).

## Cómo ejecutarlo

Abre una terminal **dentro de esta carpeta** y ejecuta:

```bash
composer dump-autoload            # regenera el autoload (solo si instalaste Composer)
php database/migrar.php           # crea la base mitienda_mvc, sus tablas y datos
php -S localhost:8000 -t public   # inicia el servidor de desarrollo
```

Luego abre **http://localhost:8000** en el navegador. Para detener el servidor: `Ctrl + C`.

> ¿La terminal dice que `php` no se reconoce? Usa la ruta completa de XAMPP:
> `C:\xampp\php\php.exe database/migrar.php` y `C:\xampp\php\php.exe -S localhost:8000 -t public`

## Estructura

```
config/config.php          datos de conexión a MySQL
public/index.php           controlador frontal y tabla de rutas
app/Core/                  Router, Database y funciones de ayuda
app/Models/                modelos (acceso a datos)
app/Controllers/           controladores (lógica de cada pantalla)
views/                     vistas (HTML)
database/migraciones/      cambios de la base de datos, en orden
database/migrar.php        aplica las migraciones pendientes
```

## Rutas disponibles

| Método | Ruta                     | Acción                      |
|--------|--------------------------|-----------------------------|
| GET    | /                        | Inicio                      |
| GET    | /categorias              | Listar categorías           |
| GET    | /categorias/crear        | Formulario de creación      |
| POST   | /categorias              | Guardar categoría           |
| GET    | /categorias/editar?id=1  | Formulario de edición       |
| POST   | /categorias/actualizar   | Guardar cambios             |
| POST   | /categorias/eliminar     | Eliminar categoría          |
