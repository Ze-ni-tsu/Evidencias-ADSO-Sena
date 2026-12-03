-- ============================================
--  Mi primer CRUD con PHP y MySQL
--  Ejecutar en phpMyAdmin > pestaña SQL
-- ============================================
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS sena_clase
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sena_clase;

CREATE TABLE IF NOT EXISTS aprendices (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  documento VARCHAR(15)  NOT NULL UNIQUE,
  nombre    VARCHAR(80)  NOT NULL,
  programa  VARCHAR(80)  NOT NULL
);

INSERT INTO aprendices (documento, nombre, programa) VALUES
('1001234567', 'Laura Gómez',    'Desarrollo de Aplicaciones'),
('1002345678', 'Andrés Martínez','Desarrollo de Aplicaciones');
