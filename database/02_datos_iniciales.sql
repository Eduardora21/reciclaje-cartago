-- Seleccionamos la base de datos del proyecto.
USE reciclaje_cartago;

-- Creamos categorías generales para organizar el catálogo.
-- Estas categorías no significan que todos los centros las acepten.
-- Evitamos duplicarlas si ejecutamos el script nuevamente.
INSERT INTO materiales (nombre, descripcion)
SELECT 'Papel y cartón', 'Categoría para materiales de papel y cartón.'
WHERE NOT EXISTS (
    SELECT 1 FROM materiales WHERE nombre = 'Papel y cartón'
);

INSERT INTO materiales (nombre, descripcion)
SELECT 'Plástico', 'Categoría para materiales plásticos según su tipo.'
WHERE NOT EXISTS (
    SELECT 1 FROM materiales WHERE nombre = 'Plástico'
);

INSERT INTO materiales (nombre, descripcion)
SELECT 'Vidrio', 'Categoría para materiales de vidrio.'
WHERE NOT EXISTS (
    SELECT 1 FROM materiales WHERE nombre = 'Vidrio'
);

INSERT INTO materiales (nombre, descripcion)
SELECT 'Metales', 'Categoría para materiales como aluminio y otros metales.'
WHERE NOT EXISTS (
    SELECT 1 FROM materiales WHERE nombre = 'Metales'
);

-- Registramos el centro mencionado en el plan municipal.
-- Queda oculto del catálogo público hasta completar su revisión.
INSERT INTO puntos_acopio (
    nombre,
    direccion,
    fuente_url,
    activo
)
SELECT
    'Centro de Acopio Municipal de Cartago',
    'Plantel Municipal de Cartago. Ubicación detallada pendiente de confirmar.',
    'https://www.muni-carta.go.cr/wp-content/uploads/2024/01/Plan-Municipal-de-Gestion-Integral-de-Residuos-Solidos-2021-2026.-Municipalidad-de-Cartago-1.pdf',
    FALSE
WHERE NOT EXISTS (
    SELECT 1
    FROM puntos_acopio
    WHERE nombre = 'Centro de Acopio Municipal de Cartago'
);

-- Comprobamos los registros creados.
SELECT id, nombre FROM materiales;

SELECT id, nombre, direccion, activo
FROM puntos_acopio;