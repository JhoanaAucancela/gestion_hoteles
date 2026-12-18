-- Ejecutar en phpMyAdmin (http://localhost/phpmyadmin) -> pestaña SQL
CREATE DATABASE IF NOT EXISTS gestion_hoteles CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gestion_hoteles;

CREATE TABLE IF NOT EXISTS habitaciones (
    habitacion_id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    tipo VARCHAR(30) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS huespedes (
    huesped_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    telefono VARCHAR(15)
);

-- Tabla intermedia: un huésped reserva una habitación entre dos fechas
CREATE TABLE IF NOT EXISTS reservas (
    reserva_id INT AUTO_INCREMENT PRIMARY KEY,
    habitacion_id INT NOT NULL,
    huesped_id INT NOT NULL,
    fecha_entrada DATE NOT NULL,
    fecha_salida DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reserva_habitacion FOREIGN KEY (habitacion_id) REFERENCES habitaciones(habitacion_id),
    CONSTRAINT fk_reserva_huesped FOREIGN KEY (huesped_id) REFERENCES huespedes(huesped_id)
);

INSERT INTO habitaciones (numero, tipo, precio, disponible) VALUES
('101', 'Simple', 35.00, 1),
('102', 'Doble', 55.00, 1),
('201', 'Matrimonial', 65.00, 1),
('202', 'Suite', 120.00, 1),
('301', 'Familiar', 90.00, 0);

INSERT INTO huespedes (nombre, apellido, email, telefono) VALUES
('María', 'López', 'maria.lopez@mail.com', '0991234567'),
('Carlos', 'Pérez', 'carlos.perez@mail.com', '0987654321'),
('Ana', 'Torres', 'ana.torres@mail.com', '0974561230');

INSERT INTO reservas (habitacion_id, huesped_id, fecha_entrada, fecha_salida, total) VALUES
(1, 1, '2026-12-20', '2026-12-23', 105.00),
(4, 2, '2026-12-24', '2026-12-26', 240.00),
(2, 3, '2027-01-05', '2027-01-10', 275.00);
