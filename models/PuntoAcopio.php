<?php

// Centraliza las consultas relacionadas con los puntos de acopio.
class PuntoAcopio
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // Consultamos únicamente los centros autorizados para aparecer en el sitio.
    public function obtenerActivos(): array
    {
        $consulta = $this->conexion->prepare(
            'SELECT id, nombre, direccion, distrito, horario, telefono
             FROM puntos_acopio
             WHERE activo = 1
             ORDER BY nombre ASC'
        );

        $consulta->execute();

        return $consulta->fetchAll();
    }
}