<?php
require_once __DIR__ . '/../config/autenticacion.php';
header('Cache-Control: no-store');

// Cerrar sesión es una acción POST protegida, no un enlace que pueda abrirse accidentalmente.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Método no permitido.');
}

if (!csrfValido($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Solicitud no válida. Regresa al panel y vuelve a intentarlo.');
}

cerrarSesionAdmin();
header('Location: /admin/login.php', true, 303);
exit;
