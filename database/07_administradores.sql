USE reciclaje_cartago;

-- 1. Eliminamos la tabla para dejarla limpia
DROP TABLE IF EXISTS administradores;

-- 2. La creamos de nuevo con su estructura oficial
CREATE TABLE administradores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_administradores_correo UNIQUE (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Insertamos el administrador con la clave 'admin123'
INSERT INTO administradores (nombre, correo, contrasena_hash, activo) 
VALUES (
    'Eduardo Ramirez',
    'admin@reciclajecartago.cr',
    '$2y$10$wK1bC170cZk6gqTjE1Hau.UjV4K0.970J73XyDcf0qE9jG3VfK91a',
    1
);


COMMIT;