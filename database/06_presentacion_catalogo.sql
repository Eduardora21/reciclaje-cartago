USE reciclaje_cartago;

-- Preparamos los campos de presentación y contacto.
-- Ejecuta esta modificación una sola vez.
ALTER TABLE puntos_acopio
    ADD COLUMN tipo VARCHAR(30) NOT NULL DEFAULT 'centro_acopio',
    ADD COLUMN whatsapp VARCHAR(20) NULL,
    ADD COLUMN canal_url VARCHAR(1000) NULL,
    ADD COLUMN canal_etiqueta VARCHAR(100) NULL;

-- Identificamos los registros por sus nombres.
-- No suponemos que los nuevos puntos tengan identificadores consecutivos.
SET @id_municipal = (
    SELECT id
    FROM puntos_acopio
    WHERE nombre = 'Centro de Acopio Municipal de Cartago'
    LIMIT 1
);

SET @id_lourdes = (
    SELECT id
    FROM puntos_acopio
    WHERE nombre = 'Gestión Integral de Residuos de Lourdes'
    LIMIT 1
);

SET @id_automercado = (
    SELECT id
    FROM puntos_acopio
    WHERE nombre = 'Auto Mercado Cartago — Campaña de reciclaje'
    LIMIT 1
);

-- El centro municipal conserva la ilustración original.
-- El enlace lleva a las redes de la Municipalidad.
UPDATE puntos_acopio
SET
    tipo = 'centro_acopio',
    imagen = 'punto-acopio-ilustracion.png',
    canal_url = 'https://www.muni-carta.go.cr/redes-sociales/',
    canal_etiqueta = 'Redes de la Municipalidad'
WHERE id = @id_municipal;

-- Lourdes corresponde a una campaña comunitaria mensual.
-- No añadimos canales que no hayamos confirmado.
UPDATE puntos_acopio
SET
    tipo = 'campana_mensual',
    imagen = 'campana-comunitaria.png'
WHERE id = @id_lourdes;

-- El enlace de Auto Mercado corresponde al sitio de la organización.
UPDATE puntos_acopio
SET
    tipo = 'campana_mensual',
    imagen = 'campana-comercial.png',
    canal_url = 'https://automercado.cr/',
    canal_etiqueta = 'Sitio de Auto Mercado'
WHERE id = @id_automercado;

-- Comprobamos los datos preparados para la nueva presentación.
SELECT
    id,
    nombre,
    tipo,
    imagen,
    whatsapp,
    canal_etiqueta,
    canal_url
FROM puntos_acopio
ORDER BY nombre;