-- Base de datos del ejercicio Cine
CREATE DATABASE IF NOT EXISTS cine CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE cine;

CREATE TABLE IF NOT EXISTS peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;
