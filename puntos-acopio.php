<?php

$tituloPagina = 'Puntos de acopio | Reciclaje Cartago';
$puntos = [];
$materiales = [];
$totalPuntos = 0;
$materialSeleccionado = null;
$busqueda = '';
$errorCarga = false;
$errorFiltro = '';

// Escapamos el texto antes de insertarlo en HTML.
function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

// Solo permitimos direcciones web con protocolo HTTP o HTTPS.
function esUrlWeb(?string $url): bool
{
    if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $esquema = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');

    return in_array($esquema, ['http', 'https'], true);
}

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $materiales = $modelo->obtenerMateriales();
    $totalPuntos = $modelo->contarActivos();

    // Validamos la categoría solicitada.
    $valorMaterial = $_GET['material'] ?? '';

    if ($valorMaterial !== '') {
        $idValidado = is_string($valorMaterial)
            ? filter_var(
                $valorMaterial,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            )
            : false;

        foreach ($materiales as $material) {
            if ($idValidado !== false && (int) $material['id'] === $idValidado) {
                $materialSeleccionado = $idValidado;
                break;
            }
        }

        if ($materialSeleccionado === null) {
            $errorFiltro = 'Selecciona un material válido de la lista.';
        }
    }

    // Validamos que la búsqueda sea texto y tenga una longitud razonable.
    $valorBusqueda = $_GET['buscar'] ?? '';

    if (!is_string($valorBusqueda)) {
        $errorFiltro = 'La búsqueda debe contener texto.';
    } else {
        $busqueda = trim($valorBusqueda);

        // Admitimos hasta 120 caracteres UTF-8.
        if (
            preg_match('//u', $busqueda) !== 1
            || preg_match('/^.{0,120}$/us', $busqueda) !== 1
        ) {
            $errorFiltro = 'La búsqueda debe tener como máximo 120 caracteres.';
            $busqueda = '';
        }
    }

    if ($errorFiltro !== '') {
        http_response_code(400);
    } else {
        $puntos = $modelo->obtenerActivos(
            $materialSeleccionado,
            $busqueda
        );
    }
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    $errorCarga = true;
}

require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Presentación del directorio, sin repetir un enlace de regreso. -->
<section class="catalogo-presentacion">
    <div class="container">
        <p class="catalogo-etiqueta">Directorio de reciclaje</p>
        <h1>Encuentra dónde entregar tus materiales</h1>

        <p class="catalogo-descripcion">
            Explora puntos de acopio y campañas en el cantón de Cartago.
            Consulta sus materiales y confirma la atención antes de tu visita.
        </p>

        <?php if (!$errorCarga): ?>
            <span class="catalogo-contador">
                <?= $totalPuntos ?>
                <?= $totalPuntos === 1 ? 'punto publicado' : 'puntos publicados' ?>
            </span>
        <?php endif; ?>
    </div>
</section>

<section class="container py-5" aria-label="Búsqueda y resultados">
    <?php if ($errorCarga): ?>
        <div class="alert alert-danger" role="alert">
            No pudimos cargar el catálogo. Intenta nuevamente más tarde.
        </div>
    <?php else: ?>

        <!-- Ambos filtros se combinan y quedan guardados en la URL. -->
        <form action="/puntos-acopio.php" method="get" class="catalogo-filtros">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label for="buscar" class="form-label fw-semibold">
                        Nombre o ubicación
                    </label>
                    <input
                        type="search"
                        id="buscar"
                        name="buscar"
                        class="form-control"
                        placeholder="Por ejemplo: Lourdes o El Molino"
                        maxlength="120"
                        value="<?= escapar($busqueda) ?>"
                    >
                </div>

                <div class="col-lg-4">
                    <label for="material" class="form-label fw-semibold">
                        Material que deseas reciclar
                    </label>
                    <select id="material" name="material" class="form-select">
                        <option value="">Todos los materiales</option>
                        <?php foreach ($materiales as $material): ?>
                            <option
                                value="<?= (int) $material['id'] ?>"
                                <?= $materialSeleccionado === (int) $material['id']
                                    ? 'selected' : '' ?>
                            >
                                <?= escapar($material['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Buscar
                        </button>
                        <a href="/puntos-acopio.php" class="btn btn-outline-success">
                            Limpiar
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <?php if ($errorFiltro !== ''): ?>
            <div class="alert alert-warning mt-4" role="alert">
                <?= escapar($errorFiltro) ?>
            </div>

        <?php elseif (empty($puntos)): ?>
            <div class="catalogo-vacio mt-4">
                <h2 class="h4 text-success">
                    <?= $totalPuntos === 0
                        ? 'Estamos preparando el directorio'
                        : 'No encontramos coincidencias' ?>
                </h2>
                <p class="text-secondary">
                    <?= $totalPuntos === 0
                        ? 'Estamos revisando los puntos antes de publicarlos.'
                        : 'Prueba otro nombre, ubicación o material.' ?>
                </p>
                <?php if ($totalPuntos > 0): ?>
                    <a href="/puntos-acopio.php" class="btn btn-outline-success">
                        Ver todos los puntos
                    </a>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="catalogo-resultados">
                <h2 class="h5 mb-0">Puntos disponibles</h2>
                <span class="text-secondary small">
                    <?= count($puntos) ?>
                    <?= count($puntos) === 1 ? 'resultado' : 'resultados' ?>
                </span>
            </div>

            <div class="row g-4">
                <?php foreach ($puntos as $punto): ?>
                    <?php
                    // Permitimos únicamente nombres simples de imágenes locales.
                    $nombreImagen = $punto['imagen'] ?? '';

                    if (
                        !preg_match(
                            '/\A[a-zA-Z0-9_-]+\.(png|jpe?g|webp)\z/i',
                            $nombreImagen
                        )
                        || !is_file(__DIR__ . '/public/img/' . $nombreImagen)
                    ) {
                        $nombreImagen = 'punto-acopio-ilustracion.png';
                    }

                    $imagenUrl = '/public/img/' . $nombreImagen;
                    $esCampana = $punto['tipo'] === 'campana_mensual';

                    // Solo generamos llamadas para números locales de ocho dígitos.
                    $telefono = preg_replace('/\D/', '', $punto['telefono'] ?? '');
                    $telefonoValido = strlen($telefono) === 8;

                    // WhatsApp se muestra únicamente cuando el campo esté confirmado.
                    $whatsapp = preg_replace('/\D/', '', $punto['whatsapp'] ?? '');

                    if (strlen($whatsapp) === 8) {
                        $whatsapp = '506' . $whatsapp;
                    }

                    $whatsappValido = preg_match('/^506[0-9]{8}$/', $whatsapp) === 1;

                    // Maps abre una búsqueda, no una ubicación exacta verificada.
                    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
                        . rawurlencode($punto['direccion'] . ', Costa Rica');

                    $fechaConsulta = !empty($punto['fecha_verificacion'])
                        ? DateTimeImmutable::createFromFormat(
                            '!Y-m-d',
                            $punto['fecha_verificacion']
                        )
                        : null;
                    ?>

                    <div class="col-md-6 col-xl-4">
                        <article class="punto-tarjeta">

                            <!-- Cada punto utiliza su ilustración asignada. -->
                            <figure class="punto-imagen mb-0">
                                <img
                                    src="<?= escapar($imagenUrl) ?>"
                                    alt="Ilustración genérica de un espacio de recepción de reciclaje."
                                    width="1536"
                                    height="1024"
                                    loading="lazy"
                                >
                                <figcaption>Imagen ilustrativa · IA</figcaption>
                            </figure>

                            <div class="punto-contenido">
                                <span class="punto-tipo <?= $esCampana ? 'punto-tipo-campana' : '' ?>">
                                    <?= $esCampana ? 'Campaña mensual' : 'Centro de acopio' ?>
                                </span>

                                <h3 class="punto-titulo">
                                    <?= escapar($punto['nombre']) ?>
                                </h3>

                                <!-- Agrupamos la información para facilitar su lectura. -->
                                <dl class="punto-datos">
                                    <dt>Ubicación</dt>
                                    <dd><?= escapar($punto['direccion']) ?></dd>

                                    <?php if (!empty($punto['distrito'])): ?>
                                        <dt>Distrito</dt>
                                        <dd><?= escapar($punto['distrito']) ?></dd>
                                    <?php endif; ?>

                                    <dt>Horario de recepción</dt>
                                    <dd>
                                        <?= escapar(
                                            $punto['horario'] ?: 'Consulta con el punto.'
                                        ) ?>
                                    </dd>

                                    <?php if (!empty($punto['telefono'])): ?>
                                        <dt>Teléfono</dt>
                                        <dd><?= escapar($punto['telefono']) ?></dd>
                                    <?php endif; ?>
                                </dl>

                                <div class="punto-materiales">
                                    <h4 class="h6 fw-bold">Materiales registrados</h4>

                                    <?php if (empty($punto['materiales'])): ?>
                                        <p class="small text-secondary">
                                            Consulta los materiales con el punto.
                                        </p>
                                    <?php else: ?>
                                        <ul class="lista-materiales">
                                            <?php foreach ($punto['materiales'] as $material): ?>
                                                <li><?= escapar($material['nombre']) ?></li>
                                            <?php endforeach; ?>
                                        </ul>

                                        <details class="punto-condiciones">
                                            <summary>Condiciones de recepción</summary>
                                            <ul class="small mt-3 ps-3">
                                                <?php foreach ($punto['materiales'] as $material): ?>
                                                    <li class="mb-2">
                                                        <strong>
                                                            <?= escapar($material['nombre']) ?>:
                                                        </strong>
                                                        <?= escapar(
                                                            $material['condiciones']
                                                            ?: 'Consulta con el punto.'
                                                        ) ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </details>
                                    <?php endif; ?>
                                </div>

                                <!-- Este bloque se alinea abajo en tarjetas de igual altura. -->
                                <div class="punto-pie">
                                    <div class="mb-3">
                                        <a
                                            href="/punto-acopio.php?id=<?= (int) $punto['id'] ?>"
                                            class="btn btn-success w-100"
                                            aria-label="<?= escapar('Ver detalles de ' . $punto['nombre']) ?>"
                                        >
                                            Ver detalles
                                        </a>
                                    </div>
                                    <div class="punto-acciones">
                                        <a
                                            href="<?= escapar($mapsUrl) ?>"
                                            class="btn btn-outline-success"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            Buscar en Maps
                                            <span class="visually-hidden">
                                                (abre en otra pestaña)
                                            </span>
                                        </a>

                                        <?php if ($telefonoValido): ?>
                                            <a
                                                href="tel:+506<?= escapar($telefono) ?>"
                                                class="btn btn-outline-success"
                                                aria-label="<?= escapar(
                                                    'Llamar a ' . $punto['nombre']
                                                ) ?>"
                                            >
                                                Llamar
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($whatsappValido): ?>
                                            <a
                                                href="https://wa.me/<?= escapar($whatsapp) ?>"
                                                class="btn btn-outline-success"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                WhatsApp
                                                <span class="visually-hidden">
                                                    (abre en otra pestaña)
                                                </span>
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (esUrlWeb($punto['canal_url'])): ?>
                                        <a
                                            href="<?= escapar($punto['canal_url']) ?>"
                                            class="punto-enlace"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            <?= escapar(
                                                $punto['canal_etiqueta']
                                                ?: 'Sitio de la organización'
                                            ) ?>
                                            <span class="visually-hidden">
                                                (abre en otra pestaña)
                                            </span>
                                        </a>
                                    <?php endif; ?>

                                    <div class="punto-fuente">
                                        <?php if (esUrlWeb($punto['fuente_url'])): ?>
                                            <a
                                                href="<?= escapar($punto['fuente_url']) ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                Fuente de información
                                                <span class="visually-hidden">
                                                    (abre en otra pestaña)
                                                </span>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($fechaConsulta): ?>
                                            <span>
                                                Consultada el
                                                <?= $fechaConsulta->format('d/m/Y') ?>.
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <p class="punto-aviso">
                                        Confirma la atención antes de visitar.
                                        La ilustración no representa el lugar real.
                                    </p>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/views/layouts/footer.php';
?>