-- Seleccionamos la base de datos creada por Docker.
USE reciclaje_cartago;

-- Guardamos la información de cada centro y su fuente de consulta.
CREATE TABLE IF NOT EXISTS puntos_acopio (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    direccion VARCHAR(500) NOT NULL,
    distrito VARCHAR(100) NULL,
    horario VARCHAR(255) NULL,
    telefono VARCHAR(50) NULL,
    imagen VARCHAR(255) NULL,
    fuente_url VARCHAR(1000) NOT NULL,
    fecha_verificacion DATE NULL,
    activo BOOLEAN NOT NULL DEFAULT FALSE,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Definimos las categorías de materiales del catálogo.
CREATE TABLE IF NOT EXISTS materiales (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(500) NULL,
    UNIQUE KEY uq_material_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Relacionamos cada centro con los materiales que acepta.
-- Un centro puede recibir varios materiales y viceversa.
CREATE TABLE IF NOT EXISTS punto_material (
    punto_acopio_id INT UNSIGNED NOT NULL,
    material_id INT UNSIGNED NOT NULL,
    condiciones VARCHAR(500) NULL,
    PRIMARY KEY (punto_acopio_id, material_id),
    CONSTRAINT fk_punto_material_punto
        FOREIGN KEY (punto_acopio_id)
        REFERENCES puntos_acopio(id),
    CONSTRAINT fk_punto_material_material
        FOREIGN KEY (material_id)
        REFERENCES materiales(id)
);