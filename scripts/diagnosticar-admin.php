<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/database.php';

echo 'Correo del administrador: ';
$correo = strtolower(trim(fgets(STDIN)));

$consulta = $conexion->prepare(
    'SELECT id, activo, contrasena_hash
     FROM administradores
     WHERE correo = :correo'
);
$consulta->execute(['correo' => $correo]);
$admin = $consulta->fetch();

if ($admin === false) {
    exit("Cuenta no encontrada.\n");
}

// Ocultamos la contraseña mientras se escribe.
$estadoTerminal = shell_exec('stty -g');

if (!is_string($estadoTerminal) || trim($estadoTerminal) === '') {
    exit("Se necesita una terminal interactiva.\n");
}

$estadoTerminal = trim($estadoTerminal);

$restaurar = static function () use ($estadoTerminal): void {
    shell_exec('stty ' . escapeshellarg($estadoTerminal));
};

register_shutdown_function($restaurar);

try {
    shell_exec('stty -echo');
    echo 'Contraseña actual, sin cambiarla: ';

    $entrada = fgets(STDIN);

    if ($entrada === false) {
        exit("No se pudo leer la contraseña.\n");
    }

    $contrasena = rtrim($entrada, "\r\n");
    echo PHP_EOL;
} finally {
    $restaurar();
}

// Esta prueba únicamente lee y verifica; no actualiza la cuenta.
$coincide = password_verify($contrasena, $admin['contrasena_hash']);

echo $coincide
    ? "VERIFICACIÓN CORRECTA: la contraseña coincide.\n"
    : "VERIFICACIÓN FALLIDA: la contraseña no coincide.\n";