<?php

// Esta herramienta solo puede utilizarse desde la terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

function leerEntrada(string $pregunta): string
{
    echo $pregunta;
    $entrada = fgets(STDIN);

    if ($entrada === false) {
        throw new RuntimeException('No se pudo leer la entrada.');
    }

    // Quitamos únicamente el salto de línea, conservando la contraseña exacta.
    return rtrim($entrada, "\r\n");
}

try {
    $correo = strtolower(trim(leerEntrada('Correo del administrador: ')));

    $consulta = $conexion->prepare(
        'SELECT id, activo FROM administradores WHERE correo = :correo'
    );
    $consulta->execute(['correo' => $correo]);
    $admin = $consulta->fetch();

    if ($admin === false) {
        exit("No existe un administrador con ese correo.\n");
    }

    if (!(bool) $admin['activo']) {
        exit("La cuenta está inactiva. No se modificó la contraseña.\n");
    }

    // Ocultamos la escritura de la contraseña en la terminal.
    $estadoTerminal = shell_exec('stty -g');

    if (!is_string($estadoTerminal) || trim($estadoTerminal) === '') {
        exit("Ejecuta el comando desde una terminal interactiva.\n");
    }

    $estadoTerminal = trim($estadoTerminal);

    $restaurarTerminal = static function () use ($estadoTerminal): void {
        shell_exec('stty ' . escapeshellarg($estadoTerminal));
    };

    register_shutdown_function($restaurarTerminal);

    try {
        shell_exec('stty -echo');

        $contrasena = leerEntrada('Nueva contraseña (no se mostrará): ');
        echo PHP_EOL;

        $confirmacion = leerEntrada('Repite la nueva contraseña: ');
        echo PHP_EOL;
    } finally {
        $restaurarTerminal();
    }

    if (strlen($contrasena) < 12 || strlen($contrasena) > 72) {
        exit("La contraseña debe tener entre 12 y 72 bytes.\n");
    }

    if ($contrasena !== $confirmacion) {
        exit("Las contraseñas no coinciden. No se modificó la cuenta.\n");
    }

    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $actualizar = $conexion->prepare(
        'UPDATE administradores
         SET contrasena_hash = :hash
         WHERE id = :id'
    );

    $actualizar->execute([
        'hash' => $hash,
        'id' => $admin['id'],
    ]);

    // Leemos nuevamente el hash para verificar lo que realmente quedó guardado.
    $verificar = $conexion->prepare(
        'SELECT contrasena_hash FROM administradores WHERE id = :id'
    );
    $verificar->execute(['id' => $admin['id']]);

    if (!password_verify($contrasena, $verificar->fetchColumn())) {
        throw new RuntimeException('La verificación de la contraseña guardada falló.');
    }

    echo "\nContraseña actualizada y verificada correctamente.\n";
} catch (Throwable $error) {
    fwrite(STDERR, "Error: " . $error->getMessage() . PHP_EOL);
    exit(1);
}