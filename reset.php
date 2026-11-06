<?php
require __DIR__ . '/config/database.php';

$correo = 'admin@reciclajecartago.cr';
$contrasena = 'Admin12345678';
$hash = password_hash($contrasena, PASSWORD_BCRYPT);

$stmt = $conexion->prepare(
    'UPDATE administradores 
     SET contrasena_hash = :hash, activo = 1 
     WHERE correo = :correo'
);
$stmt->execute([
    'hash' => $hash,
    'correo' => $correo
]);

echo "Contrasena actualizada con exito para {$correo}" . PHP_EOL;