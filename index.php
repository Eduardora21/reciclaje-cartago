<?php

try {
    // Cargamos la conexión y ejecutamos una consulta sencilla para comprobarla.
    require_once __DIR__ . '/config/database.php';
    $conexion->query('SELECT 1');

    $mensaje = 'La conexión entre PHP y MySQL funciona correctamente.';
} catch (PDOException $error) {
    // Registramos el detalle del error sin mostrarlo en la página.
    error_log($error->getMessage());

    http_response_code(500);
    $mensaje = 'No se pudo conectar con la base de datos.';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reciclaje Cartago</title>
</head>
<body>
    <h1>Reciclaje Cartago</h1>

    <!-- Mostramos el resultado de la prueba de conexión. -->
    <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>