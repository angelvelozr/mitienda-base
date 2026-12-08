-- Datos de ejemplo
INSERT INTO categorias (nombre) VALUES
  ('Abarrotes'), ('Limpieza'), ('Bebidas');

INSERT INTO productos (nombre, precio, stock, categoria_id) VALUES
  ('Arroz 1 kg', 1.25, 40, 1),
  ('Aceite 1 L', 2.80, 15, 1),
  ('Azúcar 1 kg', 1.10, 30, 1),
  ('Jabón de tocador', 0.95, 60, 2),
  ('Detergente 500 g', 2.35, 25, 2),
  ('Agua 600 ml', 0.50, 100, 3),
  ('Jugo de naranja 1 L', 1.90, 18, 3),
  ('Gaseosa 1.5 L', 1.75, 0, 3);

INSERT INTO movimientos (producto_id, tipo, cantidad) VALUES
  (1, 'entrada', 50),
  (1, 'salida', 10),
  (2, 'salida', 5);
