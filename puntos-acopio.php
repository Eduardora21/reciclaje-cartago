<?php

$tituloPagina = 'Puntos de acopio | Reciclaje Cartago';
$puntos = [];
$errorCarga = false;

try {
    // Cargamos la conexión y el modelo que consulta los centros.
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $puntos = $modelo->obtenerActivos();
} catch (PDOException $error) {
    // Diferenciamos un error de conexión de un catálogo sin registros.
    error_log($error->getMessage());
    http_response_code(500);
    $errorCarga = true;
}

// Cargamos el encabezado después de procesar la consulta.
require_once __DIR__ . '/views/layouts/header.php';
?>

<section class="container py-5">
    <a href="/" class="text-success">Volver al inicio</a>

    <h1 class="fw-bold mt-4">Puntos de acopio</h1>

    <p class="text-secondary mb-4">
        Consulta lugares para entregar materiales reciclables en el cantón
        de Cartago. Confirma las condiciones de recepción antes de trasladarte.
    </p>

    <?php if ($errorCarga): ?>
        <!-- Informamos cuando la consulta no pudo completarse. -->
        <div class="alert alert-danger" role="alert">
            No pudimos cargar los puntos de acopio. Intenta nuevamente más tarde.
        </div>

    <?php elseif (empty($puntos)): ?>
        <!-- Este mensaje aparece cuando aún no hay centros publicados. -->
        <div class="border rounded-4 bg-white p-4 p-md-5 text-center">
            <h2 class="h4 text-success">Estamos preparando el directorio</h2>

            <p class="text-secondary mb-0">
                Estamos revisando la información de los centros antes de
                publicarla. Pronto podrás consultar aquí los puntos disponibles.
            </p>
        </div>

    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($puntos as $punto): ?>
                <!-- Escapamos los datos para mostrarlos de forma segura. -->
                <div class="col-md-6 col-lg-4">
                    <article class="tarjeta-servicio">
                        <h2 class="h5 text-success fw-bold">
                            <?= htmlspecialchars(
                                $punto['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h2>

                        <p class="mt-3">
                            <?= htmlspecialchars(
                                $punto['direccion'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </p>

                        <?php if (!empty($punto['distrito'])): ?>
                            <p class="mt-3">
                                <strong>Distrito:</strong>
                                <?= htmlspecialchars(
                                    $punto['distrito'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>
                        <?php endif; ?>

                        <p class="mt-3">
                            <strong>Horario:</strong>
                            <?= htmlspecialchars(
                                $punto['horario'] ?? 'Consulta con el centro.',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </p>

                        <?php if (!empty($punto['telefono'])): ?>
                            <p class="mt-3">
                                <strong>Teléfono:</strong>
                                <?= htmlspecialchars(
                                    $punto['telefono'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php

// Cerramos la página con el pie compartido.
require_once __DIR__ . '/views/layouts/footer.php';
?>