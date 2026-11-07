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
    require __DIR__ . '/../models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $modelo->eliminar($id);
}

header('Location: /admin/index.php?eliminado=1');
exit;