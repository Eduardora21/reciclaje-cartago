-- Seleccionamos la base de datos del proyecto.
USE reciclaje_cartago;

-- Actualizamos el centro usando su clave primaria.
-- Los datos provienen del directorio de ecoins.
UPDATE puntos_acopio
SET
    direccion = 'Plantel Municipal, 1 km al sur de la esquina suroeste de los Tribunales de Justicia de Cartago.',
    horario = 'Lunes a viernes, de 7:00 a.m. a 2:00 p.m.',
    telefono = '2550-4626',
    fuente_url = 'https://www.ecoins.eco/cr-cartago-ganar',
    fecha_verificacion = '2026-10-09',
    activo = TRUE
WHERE id = 1
  AND nombre = 'Centro de Acopio Municipal de Cartago';

-- Comprobamos que el registro se actualizó correctamente.
SELECT
    id,
    nombre,
    direccion,
    horario,
    telefono,
    fuente_url,
    fecha_verificacion,
    activo
FROM puntos_acopio
WHERE id = 1;