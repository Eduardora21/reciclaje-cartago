<?php

// Centraliza las consultas del catálogo de puntos de acopio.
class PuntoAcopio
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // Obtenemos las categorías para el filtro.
    public function obtenerMateriales(): array
    {
        $consulta = $this->conexion->query(
            'SELECT id, nombre FROM materiales ORDER BY nombre ASC'
        );

        return $consulta->fetchAll();
    }

    // Contamos los puntos publicados, independientemente de los filtros.
    public function contarActivos(): int
    {
        $consulta = $this->conexion->query(
            'SELECT COUNT(*) FROM puntos_acopio WHERE activo = 1'
        );

        return (int) $consulta->fetchColumn();
    }

    // Filtramos por categoría y por nombre o ubicación.
    public function obtenerActivos(
        ?int $materialId = null,
        string $busqueda = ''
    ): array {
        $sql = '
            SELECT
                p.id,
                p.nombre,
                p.direccion,
                p.distrito,
                p.horario,
                p.telefono,
                p.imagen,
                p.tipo,
                p.whatsapp,
                p.canal_url,
                p.canal_etiqueta,
                p.fuente_url,
                p.fecha_verificacion
            FROM puntos_acopio AS p
            WHERE p.activo = 1
        ';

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

        // LOCATE busca texto literal, sin tratar % o _ como comodines.
        if ($busqueda !== '') {
            $sql .= '
                AND (
                    LOCATE(:nombre_busqueda, p.nombre) > 0
                    OR LOCATE(:direccion_busqueda, p.direccion) > 0
                    OR LOCATE(:distrito_busqueda, COALESCE(p.distrito, "")) > 0
                )
            ';
        }

        $sql .= ' ORDER BY p.nombre ASC';

        $consulta = $this->conexion->prepare($sql);

        if ($materialId !== null) {
            $consulta->bindValue(':material_id', $materialId, PDO::PARAM_INT);
        }

        if ($busqueda !== '') {
            $consulta->bindValue(':nombre_busqueda', $busqueda);
            $consulta->bindValue(':direccion_busqueda', $busqueda);
            $consulta->bindValue(':distrito_busqueda', $busqueda);
        }

        $consulta->execute();
        $puntos = $consulta->fetchAll();

        if (empty($puntos)) {
            return [];
        }

        // Recuperamos los materiales de los centros que aparecen en el resultado.
        $ids = array_map(
            static fn(array $punto): int => (int) $punto['id'],
            $puntos
        );

        $marcadores = implode(',', array_fill(0, count($ids), '?'));

        $consultaMateriales = $this->conexion->prepare(
            "SELECT
                pm.punto_acopio_id,
                m.nombre,
                pm.condiciones
             FROM punto_material AS pm
             INNER JOIN materiales AS m ON m.id = pm.material_id
             WHERE pm.punto_acopio_id IN ($marcadores)
             ORDER BY m.nombre ASC"
        );

        foreach ($ids as $indice => $id) {
            $consultaMateriales->bindValue($indice + 1, $id, PDO::PARAM_INT);
        }

        $consultaMateriales->execute();
        $materialesPorPunto = [];

        foreach ($consultaMateriales->fetchAll() as $material) {
            $materialesPorPunto[$material['punto_acopio_id']][] = [
                'nombre' => $material['nombre'],
                'condiciones' => $material['condiciones'],
            ];
        }

        // Conservamos todas las categorías de cada punto.
        foreach ($puntos as &$punto) {
            $punto['materiales'] = $materialesPorPunto[$punto['id']] ?? [];
        }

        unset($punto);

        return $puntos;
    }

    // Buscamos únicamente puntos publicados; los inactivos no tienen ficha pública.
    public function obtenerActivoPorId(int $id): ?array
    {
        $consulta = $this->conexion->prepare(
            'SELECT id, nombre, direccion, distrito, horario, telefono,
                    imagen, tipo, whatsapp, canal_url, canal_etiqueta,
                    fuente_url, fecha_verificacion
             FROM puntos_acopio
             WHERE id = :id AND activo = 1'
        );
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
        $punto = $consulta->fetch();

        if ($punto === false) {
            return null;
        }

        // La ficha muestra todas las condiciones, sin depender del filtro del catálogo.
        $consultaMateriales = $this->conexion->prepare(
            'SELECT m.nombre, pm.condiciones
             FROM punto_material AS pm
             INNER JOIN materiales AS m ON m.id = pm.material_id
             WHERE pm.punto_acopio_id = :id
             ORDER BY m.nombre ASC'
        );
        $consultaMateriales->bindValue(':id', $id, PDO::PARAM_INT);
        $consultaMateriales->execute();
        $punto['materiales'] = $consultaMateriales->fetchAll();

        return $punto;
    }

    // Crear un nuevo punto de acopio
    public function crear(array $datos): bool
    {
        $sql = 'INSERT INTO puntos_acopio (nombre, direccion, distrito, horario, telefono, tipo, activo, whatsapp, canal_url, canal_etiqueta, fuente_url, fecha_verificacion) 
                VALUES (:nombre, :direccion, :distrito, :horario, :telefono, :tipo, :activo, :whatsapp, :canal_url, :canal_etiqueta, :fuente_url, CURDATE())';
        
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            'nombre' => $datos['nombre'],
            'direccion' => $datos['direccion'],
            'distrito' => $datos['distrito'] ?? null,
            'horario' => $datos['horario'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'tipo' => $datos['tipo'] ?? 'centro_acopio',
            'activo' => isset($datos['activo']) ? 1 : 0,
            'whatsapp' => $datos['whatsapp'] ?? null,
            'canal_url' => $datos['canal_url'] ?? null,
            'canal_etiqueta' => $datos['canal_etiqueta'] ?? null,
            'fuente_url' => $datos['fuente_url'] ?? null,
        ]);
    }

    // Actualizar un punto de acopio existente
    public function actualizar(int $id, array $datos): bool
    {
        $sql = 'UPDATE puntos_acopio SET 
                    nombre = :nombre, 
                    direccion = :direccion, 
                    distrito = :distrito, 
                    horario = :horario, 
                    telefono = :telefono, 
                    tipo = :tipo, 
                    activo = :activo, 
                    whatsapp = :whatsapp, 
                    canal_url = :canal_url, 
                    canal_etiqueta = :canal_etiqueta, 
                    fuente_url = :fuente_url 
                WHERE id = :id';
        
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'nombre' => $datos['nombre'],
            'direccion' => $datos['direccion'],
            'distrito' => $datos['distrito'] ?? null,
            'horario' => $datos['horario'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'tipo' => $datos['tipo'] ?? 'centro_acopio',
            'activo' => isset($datos['activo']) ? 1 : 0,
            'whatsapp' => $datos['whatsapp'] ?? null,
            'canal_url' => $datos['canal_url'] ?? null,
            'canal_etiqueta' => $datos['canal_etiqueta'] ?? null,
            'fuente_url' => $datos['fuente_url'] ?? null,
        ]);
    }

    // Eliminar un punto de acopio
    public function eliminar(int $id): bool
    {
        // Primero eliminamos las relaciones en la tabla puente punto_material
        $stmtRelaciones = $this->conexion->prepare('DELETE FROM punto_material WHERE punto_acopio_id = :id');
        $stmtRelaciones->execute(['id' => $id]);

        // Luego eliminamos el punto de acopio
        $stmt = $this->conexion->prepare('DELETE FROM puntos_acopio WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}