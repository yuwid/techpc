-- TechPC — Instalacion limpia v1.2
-- Ejecutar en phpMyAdmin SIN seleccionar ninguna BD
-- (crea y selecciona la BD automaticamente)

SET NAMES utf8mb4;
SET foreign_key_checks = 0;

DROP DATABASE IF EXISTS techpc;
CREATE DATABASE techpc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techpc;

CREATE TABLE usuario (
  id_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categoria (
  id_categoria INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  id_categoria_padre INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id_categoria),
  CONSTRAINT fk_cat_padre FOREIGN KEY (id_categoria_padre) REFERENCES categoria(id_categoria) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE marca (
  id_marca INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_marca)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE producto (
  id_producto INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(50) NOT NULL,
  nombre VARCHAR(200) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  id_categoria INT UNSIGNED NOT NULL,
  id_marca INT UNSIGNED NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  fecha_alta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_producto),
  UNIQUE KEY uq_sku (sku),
  KEY idx_categoria (id_categoria),
  KEY idx_marca (id_marca),
  CONSTRAINT fk_prod_cat FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria) ON UPDATE CASCADE,
  CONSTRAINT fk_prod_marca FOREIGN KEY (id_marca) REFERENCES marca(id_marca) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE imagen_producto (
  id_imagen INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_producto INT UNSIGNED NOT NULL,
  ruta VARCHAR(255) NOT NULL,
  alt_text VARCHAR(200) DEFAULT '',
  orden TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id_imagen),
  KEY idx_img_prod (id_producto),
  CONSTRAINT fk_img_prod FOREIGN KEY (id_producto) REFERENCES producto(id_producto) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE especificacion_producto (
  id_especificacion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_producto INT UNSIGNED NOT NULL,
  clave VARCHAR(100) NOT NULL,
  valor VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_especificacion),
  KEY idx_esp_prod (id_producto),
  CONSTRAINT fk_esp_prod FOREIGN KEY (id_producto) REFERENCES producto(id_producto) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE carrito (
  id_carrito INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_usuario INT UNSIGNED NOT NULL,
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado ENUM('activo','guardado') NOT NULL DEFAULT 'activo',
  PRIMARY KEY (id_carrito),
  UNIQUE KEY uq_carrito_usuario (id_usuario),
  CONSTRAINT fk_carr_user FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE carrito_producto (
  id_carrito INT UNSIGNED NOT NULL,
  id_producto INT UNSIGNED NOT NULL,
  cantidad INT UNSIGNED NOT NULL DEFAULT 1,
  precio_unitario DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id_carrito, id_producto),
  CONSTRAINT fk_cp_carrito FOREIGN KEY (id_carrito) REFERENCES carrito(id_carrito) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_cp_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE log (
  id_log INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_usuario INT UNSIGNED NOT NULL,
  accion VARCHAR(50) NOT NULL,
  detalle TEXT,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_log),
  KEY idx_log_user (id_usuario),
  CONSTRAINT fk_log_user FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET foreign_key_checks = 1;

-- Categorias
INSERT INTO categoria VALUES
(1,'GPU',NULL),(2,'CPU',NULL),(3,'Disco Duro',NULL),
(4,'Fuente',NULL),(5,'Caja',NULL),(6,'RAM',NULL),
(7,'Placa Base',NULL),(8,'Refrigeracion',NULL);

-- Marcas
INSERT INTO marca VALUES
(1,'NVIDIA'),(2,'AMD'),(3,'Intel'),(4,'Samsung'),
(5,'Corsair'),(6,'Kingston'),(7,'Seagate'),(8,'ASUS'),
(9,'MSI'),(10,'Gigabyte');

-- Productos
INSERT INTO producto (sku,nombre,descripcion,precio,stock,id_categoria,id_marca) VALUES
('GPU-001','NVIDIA RTX 4080 16GB','Tarjeta grafica de alto rendimiento con 16GB GDDR6X.',1199.99,5,1,1),
('GPU-002','AMD Radeon RX 7900 XTX','GPU de gama alta con 24GB GDDR6.',999.99,4,1,2),
('CPU-001','Intel Core i9-13900K','Procesador 24 nucleos, 3.0GHz base, 5.8GHz turbo.',589.99,10,2,3),
('CPU-002','AMD Ryzen 9 7950X','Procesador 16 nucleos, 4.5GHz base.',699.99,8,2,2),
('HDD-001','Samsung 990 Pro 2TB SSD','SSD NVMe PCIe 4.0, lectura 7450 MB/s.',189.99,20,3,4),
('PSU-001','Corsair RM850x 850W','Fuente modular 80 PLUS Gold, 850W.',129.99,12,4,5),
('CASE-001','Corsair 4000D Airflow','Caja ATX con gestion de cables.',89.99,15,5,5),
('RAM-001','Kingston Fury Beast DDR5 32GB','Kit 2x16GB DDR5 5200MHz CL40.',149.99,18,6,6);

-- Especificaciones
INSERT INTO especificacion_producto (id_producto,clave,valor) VALUES
(1,'Memoria','16 GB GDDR6X'),(1,'Bus','256-bit'),(1,'TDP','320 W'),(1,'Conector','PCIe 4.0 x16'),
(2,'Memoria','24 GB GDDR6'),(2,'Bus','384-bit'),(2,'TDP','355 W'),
(3,'Nucleos','24 (8P+16E)'),(3,'Frec. base','3.0 GHz'),(3,'Frec. turbo','5.8 GHz'),(3,'Socket','LGA1700'),
(4,'Nucleos','16'),(4,'Frec. base','4.5 GHz'),(4,'Socket','AM5'),
(5,'Capacidad','2 TB'),(5,'Interfaz','PCIe 4.0 NVMe'),(5,'Lectura','7450 MB/s'),
(6,'Potencia','850 W'),(6,'Certificacion','80 PLUS Gold'),(6,'Modular','Si'),
(7,'Formato','ATX'),(7,'Ventiladores incluidos','2 x 120mm'),
(8,'Capacidad','32 GB (2x16)'),(8,'Tipo','DDR5'),(8,'Velocidad','5200 MHz');

-- Usuarios (contrasena para ambos: Test1234!)
INSERT INTO usuario (nombre,email,password_hash,rol) VALUES
('Administrador','admin@techpc.local','$2y$12$kt1py3x7kIDqFPMBO0yMYeTyK/3RlG/XoqgHcM0QR.cbMqZDgQjB2','admin'),
('Usuario Test','test@techpc.local','$2y$12$kt1py3x7kIDqFPMBO0yMYeTyK/3RlG/XoqgHcM0QR.cbMqZDgQjB2','cliente');
