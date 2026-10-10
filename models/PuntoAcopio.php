<?php

// Centraliza las consultas de centros y materiales del catálogo.
class PuntoAcopio
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // Obtenemos las categorías disponibles para el selector de materiales.
    public function obtenerMateriales(): array
    {
        $consulta = $this->conexion->prepare(
            'SELECT id, nombre
             FROM materiales
             ORDER BY nombre ASC'
        );

        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Sin filtro mostramos todos los centros activos.
    // Con un material, mostramos únicamente los centros que lo reciben.
    public function obtenerActivos(?int $materialId = null): array
    {
        $sql = '
            SELECT
                p.id,
                p.nombre,
                p.direccion,
                p.distrito,
                p.horario,
                p.telefono,
                p.fuente_url,
                p.fecha_verificacion
            FROM puntos_acopio AS p
            WHERE p.activo = 1
        ';

        // EXISTS evita duplicar centros al consultar sus relaciones.
        if ($materialId !== null) {
            $sql .= '
                AND EXISTS (
                    SELECT 1
                    FROM punto_material AS pm
                    WHERE pm.punto_acopio_id = p.id
                      AND pm.material_id = :material_id
                )
            ';
        }

        $sql .= ' ORDER BY p.nombre ASC';

        $consulta = $this->conexion->prepare($sql);

        // Enviamos el identificador como parámetro, sin insertarlo en el SQL.
        if ($materialId !== null) {
            $consulta->bindValue(
                ':material_id',
                $materialId,
                PDO::PARAM_INT
            );
        }

        $consulta->execute();
        $puntos = $consulta->fetchAll();

        // Si no hay resultados, evitamos una consulta adicional.
        if (empty($puntos)) {
            return [];
        }

        // Consultamos todos los materiales de los centros publicados.
        $consultaMateriales = $this->conexion->prepare(
            'SELECT
                pm.punto_acopio_id,
                m.nombre,
                pm.condiciones
             FROM punto_material AS pm
             INNER JOIN materiales AS m
                ON m.id = pm.material_id
             INNER JOIN puntos_acopio AS p
                ON p.id = pm.punto_acopio_id
             WHERE p.activo = 1
             ORDER BY m.nombre ASC'
        );

        $consultaMateriales->execute();
        $materialesPorPunto = [];

        foreach ($consultaMateriales->fetchAll() as $material) {
            $materialesPorPunto[$material['punto_acopio_id']][] = [
                'nombre' => $material['nombre'],
                'condiciones' => $material['condiciones'],
            ];
        }

        // Conservamos la lista completa de materiales de cada centro,
        // aunque el visitante haya filtrado por una sola categoría.
        foreach ($puntos as &$punto) {
            $punto['materiales'] = $materialesPorPunto[$punto['id']] ?? [];
        }

        unset($punto);

        return $puntos;
    }
}