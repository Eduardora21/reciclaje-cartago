-- Seleccionamos la base de datos del proyecto.
USE reciclaje_cartago;

-- Añadimos la categoría de envases multicapa sin duplicarla.
INSERT INTO materiales (nombre, descripcion)
SELECT
    'Envases multicapa',
    'Envases compuestos por varias capas, como los de tipo Tetra Pak.'
WHERE NOT EXISTS (
    SELECT 1
    FROM materiales
    WHERE nombre = 'Envases multicapa'
);

-- Relacionamos los materiales con el centro municipal.
-- Las condiciones precisan lo publicado por el directorio de ecoins.
-- No asociamos toda clase de plástico o metal de forma indiscriminada.
INSERT INTO punto_material (
    punto_acopio_id,
    material_id,
    condiciones
)
SELECT
    p.id,
    m.id,
    CASE m.nombre
        WHEN 'Papel y cartón' THEN
            'El directorio indica recepción de papel y cartón. Consulta las condiciones de entrega.'
        WHEN 'Plástico' THEN
            'El directorio indica botellas plásticas. Consulta los tipos admitidos.'
        WHEN 'Vidrio' THEN
            'El directorio indica recepción de vidrio. Consulta los tipos admitidos.'
        WHEN 'Metales' THEN
            'El directorio indica aluminio y hojalata. Consulta las condiciones de entrega.'
        WHEN 'Envases multicapa' THEN
            'El directorio indica envases de tipo Tetra Pak. Consulta las condiciones de entrega.'
    END
FROM puntos_acopio AS p
CROSS JOIN materiales AS m
WHERE p.id = 1
  AND p.nombre = 'Centro de Acopio Municipal de Cartago'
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

-- Comprobamos las cinco relaciones creadas.
SELECT
    p.nombre AS centro,
    m.nombre AS material,
    pm.condiciones
FROM punto_material AS pm
INNER JOIN puntos_acopio AS p
    ON p.id = pm.punto_acopio_id
INNER JOIN materiales AS m
    ON m.id = pm.material_id
WHERE p.id = 1
ORDER BY m.nombre;