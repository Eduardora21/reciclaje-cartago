<?php

$tituloPagina = 'Puntos de acopio | Reciclaje Cartago';
$puntos = [];
$errorCarga = false;

// Convertimos los datos en texto seguro para mostrarlos en HTML.
function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

try {
    // Cargamos la conexión y consultamos los centros con sus materiales.
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $puntos = $modelo->obtenerActivos();
} catch (PDOException $error) {
    // Registramos el error sin mostrar detalles técnicos al visitante.
    error_log($error->getMessage());
    http_response_code(500);
    $errorCarga = true;
}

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
        <div class="alert alert-danger" role="alert">
            No pudimos cargar los puntos de acopio. Intenta nuevamente más tarde.
        </div>

    <?php elseif (empty($puntos)): ?>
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
                <?php
                // Quitamos separadores para preparar el enlace telefónico.
                $numeroTelefono = preg_replace(
                    '/[^0-9]/',
                    '',
                    $punto['telefono'] ?? ''
                );

                // Admitimos únicamente direcciones web válidas para la fuente.
                $fuenteUrl = $punto['fuente_url'] ?? '';
                $esquema = strtolower(
                    parse_url($fuenteUrl, PHP_URL_SCHEME) ?? ''
                );

                $fuenteValida = filter_var(
                    $fuenteUrl,
                    FILTER_VALIDATE_URL
                ) && in_array($esquema, ['http', 'https'], true);

                // Preparamos la fecha en que consultamos la fuente.
                $fechaConsulta = null;

                if (!empty($punto['fecha_verificacion'])) {
                    $fechaConsulta = DateTimeImmutable::createFromFormat(
                        '!Y-m-d',
                        $punto['fecha_verificacion']
                    );
                }
                ?>

                <div class="col-md-6 col-lg-4">
                    <article class="tarjeta-servicio d-flex flex-column">

                        <!-- Ilustración compartida; no representa el centro real. -->
                        <figure class="mb-4">
                            <img
                                src="/public/img/punto-acopio-ilustracion.png"
                                alt="Ilustración de un punto de acopio con recipientes para materiales separados."
                                class="img-fluid rounded-3"
                                width="1536"
                                height="1024"
                                loading="lazy"
                            >

                            <figcaption class="small text-secondary mt-2">
                                Imagen ilustrativa generada con IA.
                                No representa las instalaciones del centro.
                            </figcaption>
                        </figure>

                        <h2 class="h5 text-success fw-bold">
                            <?= escapar($punto['nombre']) ?>
                        </h2>

                        <p class="mt-3">
                            <?= escapar($punto['direccion']) ?>
                        </p>

                        <?php if (!empty($punto['distrito'])): ?>
                            <p class="mt-3">
                                <strong>Distrito:</strong>
                                <?= escapar($punto['distrito']) ?>
                            </p>
                        <?php endif; ?>

                        <p class="mt-3">
                            <strong>Horario:</strong>
                            <?= escapar(
                                $punto['horario'] ?: 'Consulta con el centro.'
                            ) ?>
                        </p>

                        <?php if (!empty($punto['telefono'])): ?>
                            <p class="mt-3">
                                <strong>Teléfono:</strong>
                                <?= escapar($punto['telefono']) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Mostramos las categorías asociadas con el centro. -->
                        <div class="mt-4">
                            <h3 class="h6 fw-bold">Materiales aceptados</h3>

                            <?php if (empty($punto['materiales'])): ?>
                                <p class="small">
                                    Consulta los materiales directamente con el centro.
                                </p>
                            <?php else: ?>
                                <ul class="list-unstyled d-flex flex-wrap gap-2 mb-3">
                                    <?php foreach ($punto['materiales'] as $material): ?>
                                        <li>
                                            <span class="badge rounded-pill text-bg-light border">
                                                <?= escapar($material['nombre']) ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <!-- Desplegamos las indicaciones de cada material. -->
                                <details>
                                    <summary class="text-success fw-semibold">
                                        Consultar condiciones
                                    </summary>

                                    <ul class="small text-secondary mt-3 ps-3">
                                        <?php foreach ($punto['materiales'] as $material): ?>
                                            <li class="mb-2">
                                                <strong>
                                                    <?= escapar($material['nombre']) ?>:
                                                </strong>
                                                <?= escapar(
                                                    $material['condiciones']
                                                    ?: 'Consulta las condiciones con el centro.'
                                                ) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>
                        </div>

                        <!-- Enlaces para contactar al centro y consultar la fuente. -->
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <?php if (strlen($numeroTelefono) === 8): ?>
                                <a
                                    class="btn btn-success"
                                    href="tel:+506<?= escapar($numeroTelefono) ?>"
                                    aria-label="<?= escapar(
                                        'Llamar a ' . $punto['nombre']
                                    ) ?>"
                                >
                                    Llamar al centro
                                </a>
                            <?php endif; ?>

                            <?php if ($fuenteValida): ?>
                                <a
                                    class="btn btn-outline-success"
                                    href="<?= escapar($fuenteUrl) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Consultar fuente
                                    <span class="visually-hidden">
                                        (abre en una nueva pestaña)
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- La fecha corresponde a la consulta del directorio. -->
                        <div class="border-top pt-3 mt-4">
                            <?php if ($fechaConsulta): ?>
                                <p class="small">
                                    Fuente consultada el
                                    <time datetime="<?= escapar(
                                        $punto['fecha_verificacion']
                                    ) ?>">
                                        <?= $fechaConsulta->format('d/m/Y') ?>
                                    </time>.
                                </p>
                            <?php endif; ?>

                            <p class="small mt-2">
                                Los horarios y las condiciones pueden cambiar.
                                Confirma con el centro antes de tu visita.
                            </p>
                        </div>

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