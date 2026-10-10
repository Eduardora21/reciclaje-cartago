-- Seleccionamos la base de datos del proyecto.
USE reciclaje_cartago;

-- Registramos el punto de recepción de Lourdes.
-- Su atención corresponde a una campaña mensual.
INSERT INTO puntos_acopio (
    nombre,
    direccion,
    horario,
    telefono,
    fuente_url,
    fecha_verificacion,
    activo
)
SELECT
    'Gestión Integral de Residuos de Lourdes',
    'Casa del Pueblo, 300 metros norte de la iglesia de Lourdes, Aguacaliente de Cartago.',
    'Segundo sábado de cada mes, de 8:00 a.m. a 11:00 a.m. Confirma la realización de la campaña.',
    '8350-3320',
    'https://www.ecoins.eco/cr-cartago-ganar',
    '2026-10-10',
    TRUE
WHERE NOT EXISTS (
    SELECT 1
    FROM puntos_acopio
    WHERE nombre = 'Gestión Integral de Residuos de Lourdes'
);

-- Registramos la campaña de Auto Mercado Cartago.
-- Este es el horario de recepción publicado, no el del supermercado.
INSERT INTO puntos_acopio (
    nombre,
    direccion,
    horario,
    telefono,
    fuente_url,
    fecha_verificacion,
    activo
)
SELECT
    'Auto Mercado Cartago — Campaña de reciclaje',
    'Frente a la plaza de deportes de los Padres Salesianos, Barrio El Molino, Cartago.',
    'Primer sábado de cada mes, de 10:00 a.m. a 3:00 p.m. Confirma la realización de la campaña.',
    '2278-4433',
    'https://www.ecoins.eco/cr-cartago-ganar',
    '2026-10-10',
    TRUE
WHERE NOT EXISTS (
    SELECT 1
    FROM puntos_acopio
    WHERE nombre = 'Auto Mercado Cartago — Campaña de reciclaje'
);

-- Asociamos las cinco categorías existentes con ambos puntos.
-- Las condiciones distinguen los materiales publicados para cada uno.
INSERT INTO punto_material (
    punto_acopio_id,
    material_id,
    condiciones
)
SELECT
    p.id,
    m.id,
    CASE
        WHEN m.nombre = 'Papel y cartón' THEN
            'El directorio indica papel y cartón. Confirma la preparación requerida.'
        WHEN m.nombre = 'Vidrio' THEN
            'El directorio indica vidrio. Confirma los tipos de vidrio admitidos.'
        WHEN m.nombre = 'Envases multicapa' THEN
            'El directorio indica envases de tipo Tetra Pak. Confirma las condiciones de entrega.'
        WHEN m.nombre = 'Metales'
             AND p.nombre = 'Gestión Integral de Residuos de Lourdes' THEN
            'El directorio indica aluminio y hojalata.'
        WHEN m.nombre = 'Metales' THEN
            'El directorio indica aluminio. No se ha confirmado recepción de otros metales.'
        WHEN m.nombre = 'Plástico'
             AND p.nombre = 'Gestión Integral de Residuos de Lourdes' THEN
            'El directorio indica botellas, bolsas y tapas plásticas. Confirma los tipos admitidos.'
        WHEN m.nombre = 'Plástico' THEN
            'El directorio indica botellas plásticas #1 y #2, bandejas PET #1 y tapas plásticas.'
    END
FROM puntos_acopio AS p
CROSS JOIN materiales AS m
WHERE p.nombre IN (
    'Gestión Integral de Residuos de Lourdes',
    'Auto Mercado Cartago — Campaña de reciclaje'
)
AND m.nombre IN (
    'Papel y cartón',
    'Plástico',
    'Vidrio',
    'Metales',
    'Envases multicapa'
)
AND NOT EXISTS (
    SELECT 1
    FROM punto_material AS pm
    WHERE pm.punto_acopio_id = p.id
      AND pm.material_id = m.id
);

-- Comprobamos los puntos publicados y sus cantidades de categorías.
SELECT
    p.id,
    p.nombre,
    p.horario,
    COUNT(pm.material_id) AS categorias_registradas
FROM puntos_acopio AS p
LEFT JOIN punto_material AS pm
    ON pm.punto_acopio_id = p.id
WHERE p.activo = TRUE
GROUP BY p.id, p.nombre, p.horario
ORDER BY p.nombre;