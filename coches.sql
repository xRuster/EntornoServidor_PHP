-- Crear la base de datos
CREATE DATABASE taller_coches;

-- Usar la base de datos
USE taller_coches;

-- Crear la tabla coches con 5 campos
CREATE TABLE coches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    año INT NOT NULL,
    color VARCHAR(30) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL
);

-- Insertar algunos datos de ejemplo
INSERT INTO coches (marca, modelo, año, color, precio) VALUES
('Toyota', 'Corolla', 2020, 'Blanco', 18500.00),
('Honda', 'Civic', 2021, 'Negro', 22000.00),
('Ford', 'Mustang', 2019, 'Rojo', 35000.00),
('Seat', 'León', 2022, 'Gris', 21000.00);