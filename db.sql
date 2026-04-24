CREATE DATABASE IF NOT EXISTS restaurante_buen_sabor CHARACTER SET utf8mb4;
USE restaurante_buen_sabor;

CREATE TABLE menu (
  id          INT           AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(100)  NOT NULL,
  categoria   VARCHAR(50)   NOT NULL,
  precio      DECIMAL(6,2)  NOT NULL,
  disponible  TINYINT(1)    NOT NULL DEFAULT 1,
  descripcion TEXT          NULL
);

CREATE TABLE pedidos (
  id             INT          AUTO_INCREMENT PRIMARY KEY,
  id_menu        INT          NOT NULL,
  nombre_cliente VARCHAR(100) NOT NULL,
  cantidad       INT          NOT NULL,
  tipo_pedido    VARCHAR(20)  NOT NULL,
  notas          VARCHAR(255) NULL,
  fecha          DATETIME     DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_menu) REFERENCES menu(id)
);

INSERT INTO menu (nombre, categoria, precio, disponible, descripcion) VALUES
('Pupusas de frijol y queso', 'Plato fuerte', 0.50, 1, 'Con curtido y salsa de tomate'),
('Sopa de res',               'Plato fuerte', 3.50, 1, 'Caldo con verduras de temporada'),
('Limonada natural',          'Bebida',        1.00, 1, NULL),
('Flan de vainilla',          'Postre',        1.50, 1, 'Postre casero al baño maría'),
('Desayuno típico',           'Desayuno',      2.50, 0, 'Huevos, frijoles, crema y tortillas');

INSERT INTO pedidos (id_menu, nombre_cliente, cantidad, tipo_pedido, notas) VALUES
(1, 'María López',     6, 'Local',       NULL),
(2, 'Carlos Ramos',    2, 'Para llevar', 'Sin chile'),
(3, 'Ana García',      4, 'Local',       NULL),
(5, 'Pedro Martínez',  1, 'Delivery',    'Antes de las 8am'),
(4, 'Lucía Hernández', 3, 'Para llevar', NULL);
