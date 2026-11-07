<?php
require_once __DIR__ . '/../config/autenticacion.php';

if (!adminEnSesion()) {
    header('Location: /admin/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

if (!csrfValido($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Solicitud no válida (CSRF token inválido).');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    require __DIR__ . '/../config/database.php';
    
    // Consultamos el estado actual para invertirlo (toggle)
    $stmt = $conexion->prepare('SELECT activo FROM puntos_acopio WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $punto = $stmt->fetch();

    if ($punto !== false) {
        $nuevoEstado = $punto['activo'] ? 0 : 1;
        
        $update = $conexion->prepare('UPDATE puntos_acopio SET activo = :activo WHERE id = :id');
        $update->execute([
            'activo' => $nuevoEstado,
            'id' => $id
        ]);
    }
}

header('Location: /admin/index.php?estado=1');
exit;