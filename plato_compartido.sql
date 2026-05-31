CREATE DATABASE IF NOT EXISTS plato_compartido CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE plato_compartido;

DROP TABLE IF EXISTS donacion;
DROP TABLE IF EXISTS cuenta_donador;
DROP TABLE IF EXISTS beneficiario;
DROP TABLE IF EXISTS donador;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS centro_apoyo;
DROP TABLE IF EXISTS categoria_alimento;

CREATE TABLE categoria_alimento (
	id_categoria     INT AUTO_INCREMENT PRIMARY KEY,
	nombre_categoria VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE centro_apoyo (
	id_centro INT AUTO_INCREMENT PRIMARY KEY,
	nombre    VARCHAR(150) NOT NULL,
	direccion VARCHAR(255),
	telefono  VARCHAR(20)
);

-- contrasena guardada como MD5
CREATE TABLE usuario (
	id_usuario INT AUTO_INCREMENT PRIMARY KEY,
	correo     VARCHAR(150) NOT NULL UNIQUE,
	contrasena VARCHAR(255) NOT NULL,
	id_centro  INT NOT NULL,
	FOREIGN KEY (id_centro) REFERENCES centro_apoyo(id_centro)
);

CREATE TABLE donador (
	id_donador INT AUTO_INCREMENT PRIMARY KEY,
	nombre     VARCHAR(150) NOT NULL,
	correo     VARCHAR(150),
	telefono   VARCHAR(20),
	direccion  VARCHAR(255)
);

-- contrasena guardada como MD5
CREATE TABLE cuenta_donador (
	id_cuenta  INT AUTO_INCREMENT PRIMARY KEY,
	correo     VARCHAR(150) NOT NULL UNIQUE,
	contrasena VARCHAR(255) NOT NULL,
	id_donador INT NOT NULL,
	FOREIGN KEY (id_donador) REFERENCES donador(id_donador)
);

CREATE TABLE beneficiario (
	id_beneficiario INT AUTO_INCREMENT PRIMARY KEY,
	nombre          VARCHAR(150) NOT NULL,
	telefono        VARCHAR(20),
	direccion       VARCHAR(255),
	id_centro       INT,
	FOREIGN KEY (id_centro) REFERENCES centro_apoyo(id_centro)
);

CREATE TABLE donacion (
	id_donacion  INT AUTO_INCREMENT PRIMARY KEY,
	cantidad     DECIMAL(10,2) NOT NULL,
	descripcion  TEXT,
	fecha        DATETIME DEFAULT CURRENT_TIMESTAMP,
	estado       ENUM('pendiente','entregada') DEFAULT 'pendiente',
	id_donador   INT,
	id_centro    INT,
	id_categoria INT,
	FOREIGN KEY (id_donador)   REFERENCES donador(id_donador),
	FOREIGN KEY (id_centro)    REFERENCES centro_apoyo(id_centro),
	FOREIGN KEY (id_categoria) REFERENCES categoria_alimento(id_categoria)
);

INSERT INTO categoria_alimento (nombre_categoria) VALUES
('Verduras y Frutas'), ('Lácteos'), ('Granos y Cereales'), ('Carnes'), ('Alimentos preparados');

INSERT INTO centro_apoyo (nombre, direccion, telefono) VALUES
('Centro Comunitario Norte', 'Calle Zaragoza 100, Obregón', '6444444444'),
('Albergue San Juan',        'Av. Jalisco 55, Obregón',     '6445555555'),
('Casa del Migrante',        'Calle Sonora 30, Obregón',    '6446666666');

-- contrasena: admin123 en MD5
INSERT INTO usuario (correo, contrasena, id_centro) VALUES
('norte@platoc.com',    MD5('admin123'), 1),
('sanjuan@platoc.com',  MD5('admin123'), 2),
('migrante@platoc.com', MD5('admin123'), 3);

INSERT INTO donador (nombre, correo, telefono, direccion) VALUES
('Restaurante El Rancho', 'rancho@email.com',   '6441111111', 'Blvd. García Morales'),
('Tienda La Estrella',    'estrella@email.com', '6442222222', 'Av. Hidalgo 45'),
('Juan Pérez',            'juan@email.com',     '6443333333', 'Col. Villa Sonora');

INSERT INTO beneficiario (nombre, telefono, direccion, id_centro) VALUES
('Familia García',  '6441234567', 'Col. Centro, Obregón',   1),
('Familia López',   '6449876543', 'Col. Morelos, Obregón',  2),
('María Hernández', '6445551234', 'Col. Progreso, Obregón', 3);

INSERT INTO donacion (cantidad, descripcion, fecha, estado, id_donador, id_centro, id_categoria) VALUES
(15.00, 'Verduras frescas del día.',           NOW(),                           'pendiente', 1, 1, 1),
(8.50,  'Leche y queso en buen estado.',       DATE_SUB(NOW(), INTERVAL 1 DAY), 'entregada', 2, 2, 2),
(20.00, 'Arroz y frijol para distribución.',   DATE_SUB(NOW(), INTERVAL 3 DAY), 'entregada', 3, 1, 3),
(5.00,  'Carne de res empacada.',              DATE_SUB(NOW(), INTERVAL 5 DAY), 'pendiente', 1, 3, 4),
(12.00, 'Comida preparada lista para servir.', DATE_SUB(NOW(), INTERVAL 7 DAY), 'entregada', 2, 2, 5);
