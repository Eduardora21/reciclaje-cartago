<?php

// Este archivo solo puede ejecutarse desde la terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

function solicitarDato(string $pregunta): string
{
    echo $pregunta;

    $entrada = fgets(STDIN);

    if ($entrada === false) {
        exit("No se pudo leer la entrada.\n");
    }

    return trim($entrada);
}

echo "Crear administrador de Reciclaje Cartago\n\n";

$nombre = solicitarDato('Nombre: ');
$correo = strtolower(solicitarDato('Correo: '));

if ($nombre === '' || strlen($nombre) > 100) {
    exit("Escribe un nombre válido de hasta 100 bytes.\n");
}

if (
    !filter_var($correo, FILTER_VALIDATE_EMAIL)
    || strlen($correo) > 150
) {
    exit("El correo no es válido.\n");
}

// La terminal oculta la contraseña mientras la escribes.
$estadoTerminal = shell_exec('stty -g');

if (!is_string($estadoTerminal) || trim($estadoTerminal) === '') {
    exit("Ejecuta el script en una terminal interactiva.\n");
}

$estadoTerminal = trim($estadoTerminal);
$restaurarTerminal = static function () use ($estadoTerminal): void {
    shell_exec('stty ' . escapeshellarg($estadoTerminal));
};

// Restauramos la terminal incluso si ocurre un error inesperado.
register_shutdown_function($restaurarTerminal);

try {
    shell_exec('stty -echo');

    $contrasena = solicitarDato('Contraseña (no se mostrará): ');
    echo PHP_EOL;

    $confirmacion = solicitarDato('Repite la contraseña: ');
    echo PHP_EOL;
} finally {
    $restaurarTerminal();
}

if (strlen($contrasena) < 12 || strlen($contrasena) > 72) {
    exit("Usa una contraseña de entre 12 y 72 bytes.\n");
}

if ($contrasena !== $confirmacion) {
    exit("Las contraseñas no coinciden.\n");
}

try {
    // Comprobamos si ya existe una cuenta con este correo.
    $consulta = $conexion->prepare(
        'SELECT id FROM administradores WHERE correo = :correo'
    );
    $consulta->execute(['correo' => $correo]);

    if ($consulta->fetch() !== false) {
        exit("Ya existe un administrador con ese correo.\n");
    }

    // Solo guardamos el hash; la contraseña original no se almacena.
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $insertar = $conexion->prepare(
        'INSERT INTO administradores (nombre, correo, contrasena_hash)
         VALUES (:nombre, :correo, :contrasena_hash)'
    );

    $insertar->execute([
        'nombre' => $nombre,
        'correo' => $correo,
        'contrasena_hash' => $hash,
    ]);

    echo "\nAdministrador creado correctamente.\n";
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit("No se pudo crear el administrador. Revisa la conexión y la tabla.\n");
}