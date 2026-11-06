<?php
require __DIR__ . '/config/database.php';

$correo = 'admin@reciclajecartago.cr';
$stmt = $conexion->prepare('SELECT id, correo, contrasena_hash, activo FROM administradores WHERE correo = :correo');
$stmt->execute(['correo' => $correo]);
$admin = $stmt->fetch();

if (!$admin) {
    echo "NO EXISTE EL USUARIO EN LA BD\n";
    exit;
}

echo "USUARIO: " . $admin['correo'] . "\n";
echo "ACTIVO: " . ($admin['activo'] ? 'SI' : 'NO') . "\n";
echo "HASH GUARDADO: " . $admin['contrasena_hash'] . "\n";
echo "LONGITUD DEL HASH: " . strlen($admin['contrasena_hash']) . " (debe ser 60)\n";
echo "COINCIDE 'Admin12345678': " . (password_verify('Admin12345678', $admin['contrasena_hash']) ? 'SI' : 'NO') . "\n";
echo "COINCIDE 'password': " . (password_verify('password', $admin['contrasena_hash']) ? 'SI' : 'NO') . "\n";
echo "COINCIDE 'admin123': " . (password_verify('admin123', $admin['contrasena_hash']) ? 'SI' : 'NO') . "\n";