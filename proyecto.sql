-- Crear base de datos
CREATE DATABASE IF NOT EXISTS proyecto;
USE proyecto;

-- Tabla usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha DATE NOT NULL
);

-- Tabla marcas (categorías)
CREATE TABLE marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla entradas
CREATE TABLE entradas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    marcas_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (marcas_id) REFERENCES marcas(id)
);

-- Insertar marcas iniciales
INSERT INTO marcas (nombre) VALUES ('BMW');
INSERT INTO marcas (nombre) VALUES ('Ford');
INSERT INTO marcas (nombre) VALUES ('Tesla');
INSERT INTO marcas (nombre) VALUES ('Toyota');

-- Insertar usuario de ejemplo (password: admin123, hasheado con MD5 para simplicidad; usa bcrypt en producción)
INSERT INTO usuarios (nombre, apellidos, email, password, fecha) VALUES ('Admin', 'User', 'admin@example.com', MD5('admin123'), CURDATE());