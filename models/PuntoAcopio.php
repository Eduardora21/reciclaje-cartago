<?php

// Centraliza las consultas de centros y materiales del catálogo.
class PuntoAcopio
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerActivos(): array
    {
        // Consultamos los centros publicados.
        $consulta = $this->conexion->prepare(
            'SELECT
                id,
                nombre,
                direccion,
                distrito,
                horario,
                telefono,
                fuente_url,
                fecha_verificacion
             FROM puntos_acopio
             WHERE activo = 1
             ORDER BY nombre ASC'
        );

        $consulta->execute();
        $puntos = $consulta->fetchAll();

        // Organizamos los materiales por centro usando una sola consulta adicional.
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

        // Cada centro incluye su lista de materiales, aunque esté vacía.
        foreach ($puntos as &$punto) {
            $punto['materiales'] = $materialesPorPunto[$punto['id']] ?? [];
        }

        unset($punto);

        return $puntos;
    }
}