<?php
$tituloPagina = 'Detalle del punto | Reciclaje Cartago';
$punto = null;
$errorCarga = false;

// Todo dato mostrado se convierte en texto seguro para HTML.
function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esUrlWeb(?string $url): bool
{
    return $url && filter_var($url, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true);
}

// Rechazamos IDs ausentes, negativos, texto y parámetros enviados como arreglos.
$valorId = $_GET['id'] ?? null;
$id = is_string($valorId)
    ? filter_var($valorId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;

if ($id === false) {
    http_response_code(404);
} else {
    try {
        require_once __DIR__ . '/config/database.php';
        require_once __DIR__ . '/models/PuntoAcopio.php';
        $modelo = new PuntoAcopio($conexion);
        $punto = $modelo->obtenerActivoPorId($id);

        if ($punto === null) {
            http_response_code(404);
        } else {
            $tituloPagina = $punto['nombre'] . ' | Reciclaje Cartago';
        }
    } catch (PDOException $error) {
        error_log($error->getMessage());
        http_response_code(500);
        $errorCarga = true;
    }
}

if (!$errorCarga && $punto === null) {
    $tituloPagina = 'Punto no disponible | Reciclaje Cartago';
}

require __DIR__ . '/views/layouts/header.php';
?>

<?php if ($errorCarga || $punto === null): ?>
    <section class="container py-5">
        <div class="catalogo-vacio">
            <h1 class="h3 text-success">
                <?= $errorCarga ? 'No pudimos cargar la información' : 'Este punto no está disponible' ?>
            </h1>
            <p class="text-secondary">
                <?= $errorCarga
                    ? 'Intenta nuevamente más tarde.'
                    : 'El enlace puede ser incorrecto o el punto ya no está publicado.' ?>
            </p>
            <a href="/puntos-acopio.php" class="btn btn-success">Explorar el directorio</a>
        </div>
    </section>
<?php else: ?>
    <?php
    // Las imágenes se toman únicamente del directorio local del proyecto.
    $nombreImagen = $punto['imagen'] ?? '';
    if (!preg_match('/\A[a-zA-Z0-9_-]+\.(png|jpe?g|webp)\z/i', $nombreImagen)
        || !is_file(__DIR__ . '/public/img/' . $nombreImagen)) {
        $nombreImagen = 'punto-acopio-ilustracion.png';
    }
    $esCampana = $punto['tipo'] === 'campana_mensual';
    $telefono = preg_replace('/\D/', '', $punto['telefono'] ?? '');
    $whatsapp = preg_replace('/\D/', '', $punto['whatsapp'] ?? '');
    if (strlen($whatsapp) === 8) {
        $whatsapp = '506' . $whatsapp;
    }
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
        . rawurlencode($punto['direccion'] . ', Costa Rica');
    $fecha = !empty($punto['fecha_verificacion'])
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $punto['fecha_verificacion'])
        : false;
    ?>

    <section class="catalogo-presentacion">
        <div class="container">
            <nav aria-label="Ruta de navegación" class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a class="text-success" href="/">Inicio</a></li>
                    <li class="breadcrumb-item"><a class="text-success" href="/puntos-acopio.php">Puntos de acopio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ficha del centro</li>
                </ol>
            </nav>
            <p class="catalogo-etiqueta"><?= $esCampana ? 'Campaña mensual' : 'Centro de acopio' ?></p>
            <h1><?= escapar($punto['nombre']) ?></h1>
            <p class="catalogo-descripcion mb-0">
                Consulta las condiciones de recepción y confirma la atención antes de tu visita.
            </p>
        </div>
    </section>

    <section class="container py-5" aria-label="Información del punto de acopio">
        <div class="row g-4">
            <div class="col-lg-5">
                <article class="punto-tarjeta">
                    <figure class="punto-imagen mb-0">
                        <img src="/public/img/<?= escapar($nombreImagen) ?>"
                             alt="Ilustración genérica de recepción de reciclaje; no representa el lugar real."
                             width="1536" height="1024" class="img-fluid">
                        <figcaption>Imagen ilustrativa · IA</figcaption>
                    </figure>
                    <div class="punto-contenido">
                        <h2 class="h4 fw-bold text-success mb-4">Planifica tu visita</h2>
                        <dl class="punto-datos">
                            <dt>Dirección</dt>
                            <dd><?= escapar($punto['direccion']) ?></dd>
                            <?php if (!empty($punto['distrito'])): ?>
                                <dt>Distrito</dt><dd><?= escapar($punto['distrito']) ?></dd>
                            <?php endif; ?>
                            <dt>Horario de recepción</dt>
                            <dd><?= escapar($punto['horario'] ?: 'Consulta con el punto.') ?></dd>
                            <?php if (!empty($punto['telefono'])): ?>
                                <dt>Teléfono</dt><dd><?= escapar($punto['telefono']) ?></dd>
                            <?php endif; ?>
                        </dl>
                        <div class="punto-pie">
                            <div class="punto-acciones">
                                <a href="<?= escapar($mapsUrl) ?>" class="btn btn-success"
                                   target="_blank" rel="noopener noreferrer">
                                    Buscar en Maps<span class="visually-hidden"> (abre otra pestaña)</span>
                                </a>
                                <?php if (strlen($telefono) === 8): ?>
                                    <a href="tel:+506<?= escapar($telefono) ?>" class="btn btn-outline-success">Llamar</a>
                                <?php endif; ?>
                                <?php if (preg_match('/^506[0-9]{8}$/', $whatsapp) === 1): ?>
                                    <a href="https://wa.me/<?= escapar($whatsapp) ?>" class="btn btn-outline-success"
                                       target="_blank" rel="noopener noreferrer">
                                        WhatsApp<span class="visually-hidden"> (abre otra pestaña)</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php if (esUrlWeb($punto['canal_url'])): ?>
                                <a href="<?= escapar($punto['canal_url']) ?>" class="punto-enlace"
                                   target="_blank" rel="noopener noreferrer">
                                    <?= escapar($punto['canal_etiqueta'] ?: 'Sitio de la organización') ?>
                                    <span class="visually-hidden"> (abre otra pestaña)</span>
                                </a>
                            <?php endif; ?>
                            <p class="punto-aviso">Maps abre una búsqueda por dirección. Confirma el lugar con el centro.</p>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-7">
                <div class="tarjeta-servicio">
                    <h2 class="h4 fw-bold text-success mb-3">Materiales y condiciones de entrega</h2>
                    <p class="text-secondary">Revisa las condiciones de cada categoría antes de preparar tus materiales.</p>
                    <?php if (empty($punto['materiales'])): ?>
                        <p>Los materiales aún no están registrados. Consulta directamente con el punto.</p>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($punto['materiales'] as $material): ?>
                                <div class="col-12">
                                    <section class="border rounded-3 p-3 bg-light">
                                        <h3 class="h6 mb-2"><?= escapar($material['nombre']) ?></h3>
                                        <p class="small mb-0"><?= escapar($material['condiciones'] ?: 'Confirma las condiciones con el punto.') ?></p>
                                    </section>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-success mt-4 mb-4">
                        <h3 class="h6 fw-bold">Antes de ir</h3>
                        <p class="small mb-0">
                            <?= $esCampana
                                ? 'Confirma que la próxima campaña se realizará y consulta sus horarios antes de trasladarte.'
                                : 'Confirma el horario y la recepción del material, especialmente si llevarás cantidades grandes.' ?>
                        </p>
                    </div>
                    <div class="border-top pt-4">
                        <h2 class="h6 fw-bold">Origen de la información</h2>
                        <?php if (esUrlWeb($punto['fuente_url'])): ?>
                            <a href="<?= escapar($punto['fuente_url']) ?>" class="text-success"
                               target="_blank" rel="noopener noreferrer">
                                Consultar la fuente<span class="visually-hidden"> (abre otra pestaña)</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($fecha): ?>
                            <p class="small text-secondary mt-2 mb-0">Fuente consultada el <?= $fecha->format('d/m/Y') ?>.</p>
                        <?php endif; ?>
                        <p class="small text-secondary mt-2 mb-3">La imagen es una ilustración generada con IA, no una fotografía del centro.</p>
                        <a href="/contacto.php" class="btn btn-outline-success btn-sm">Reportar información incorrecta</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
