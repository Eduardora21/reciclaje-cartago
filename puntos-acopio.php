<?php

$tituloPagina = 'Puntos de acopio | Reciclaje Cartago';
$puntos = [];
$materiales = [];
$materialSeleccionado = null;
$nombreMaterialSeleccionado = '';
$errorCarga = false;
$errorFiltro = '';

// Convertimos los valores en texto seguro para mostrarlos en HTML.
function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

try {
    // Cargamos la conexión y el modelo del catálogo.
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $materiales = $modelo->obtenerMateriales();

    // Revisamos el filtro recibido en la dirección de la página.
    $valorFiltro = $_GET['material'] ?? '';

    if ($valorFiltro !== '') {
        // Solo admitimos un identificador entero positivo.
        $idValidado = is_string($valorFiltro)
            ? filter_var(
                $valorFiltro,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            )
            : false;

        if ($idValidado !== false) {
            // Comprobamos que la categoría exista en la base de datos.
            foreach ($materiales as $material) {
                if ((int) $material['id'] === $idValidado) {
                    $materialSeleccionado = $idValidado;
                    $nombreMaterialSeleccionado = $material['nombre'];
                    break;
                }
            }
        }

        if ($materialSeleccionado === null) {
            http_response_code(400);
            $errorFiltro = 'El material seleccionado no es válido. Elige una categoría de la lista.';
        }
    }

    // Consultamos el catálogo únicamente si el filtro es válido.
    if ($errorFiltro === '') {
        $puntos = $modelo->obtenerActivos($materialSeleccionado);
    }
} catch (PDOException $error) {
    // Registramos los detalles técnicos sin mostrarlos al visitante.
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

    <?php else: ?>

        <!-- El filtro usa GET para poder compartir o guardar la búsqueda. -->
        <form
            action="/puntos-acopio.php"
            method="get"
            class="bg-white border rounded-4 p-4 mb-4"
        >
            <div class="row g-3 align-items-end">
                <div class="col-md-7 col-lg-6">
                    <label for="material" class="form-label fw-semibold">
                        ¿Qué material deseas reciclar?
                    </label>

                    <select id="material" name="material" class="form-select">
                        <option value="">Todos los materiales</option>

                        <?php foreach ($materiales as $material): ?>
                            <option
                                value="<?= (int) $material['id'] ?>"
                                <?= $materialSeleccionado === (int) $material['id']
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= escapar($material['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-5 col-lg-6">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success">
                            Filtrar
                        </button>

                        <a href="/puntos-acopio.php" class="btn btn-outline-success">
                            Limpiar
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <?php if ($errorFiltro !== ''): ?>
            <!-- No confundimos un filtro incorrecto con una búsqueda sin resultados. -->
            <div class="alert alert-warning" role="alert">
                <?= escapar($errorFiltro) ?>
            </div>

        <?php elseif (empty($puntos)): ?>
            <div class="border rounded-4 bg-white p-4 p-md-5 text-center">
                <?php if ($materialSeleccionado !== null): ?>
                    <h2 class="h4 text-success">No encontramos centros publicados</h2>

                    <p class="text-secondary mb-3">
                        No hay centros en este catálogo que tengan registrado
                        el material
                        <strong><?= escapar($nombreMaterialSeleccionado) ?></strong>.
                    </p>

                    <a href="/puntos-acopio.php" class="btn btn-outline-success">
                        Ver todos los centros
                    </a>
                <?php else: ?>
                    <h2 class="h4 text-success">Estamos preparando el directorio</h2>

                    <p class="text-secondary mb-0">
                        Estamos revisando la información de los centros antes
                        de publicarla.
                    </p>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <!-- Indicamos cuántos centros coinciden con la consulta. -->
            <p class="text-secondary mb-4">
                <?= count($puntos) ?>
                <?= count($puntos) === 1
                    ? 'centro encontrado'
                    : 'centros encontrados' ?>

                <?php if ($materialSeleccionado !== null): ?>
                    para
                    <strong><?= escapar($nombreMaterialSeleccionado) ?></strong>
                <?php endif; ?>.
            </p>

            <div class="row g-4">
                <?php foreach ($puntos as $punto): ?>
                    <?php
                    // Preparamos el número para el enlace de llamada.
                    $numeroTelefono = preg_replace(
                        '/[^0-9]/',
                        '',
                        $punto['telefono'] ?? ''
                    );

                    // Solo admitimos enlaces HTTP o HTTPS para la fuente.
                    $fuenteUrl = $punto['fuente_url'] ?? '';
                    $esquema = strtolower(
                        parse_url($fuenteUrl, PHP_URL_SCHEME) ?? ''
                    );

                    $fuenteValida = filter_var(
                        $fuenteUrl,
                        FILTER_VALIDATE_URL
                    ) && in_array($esquema, ['http', 'https'], true);

                    // Preparamos la fecha de consulta del directorio.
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

                            <!-- La ilustración no representa las instalaciones reales. -->
                            <figure class="mb-4">
                                <img
                                    src="/public/img/punto-acopio-ilustracion.png"
                                    alt="Ilustración de un punto de acopio con materiales separados."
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

                            <!-- Conservamos todas las categorías que recibe el centro. -->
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

                            <!-- Contacto y consulta de la información original. -->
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

                            <!-- Aclaramos cuándo consultamos los datos publicados. -->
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
    <?php endif; ?>
</section>

<?php

// Cargamos el pie de página compartido.
require_once __DIR__ . '/views/layouts/footer.php';
?>