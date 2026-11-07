<?php
$tituloPagina = 'Detalle del punto | Reciclaje Cartago';
$punto = null;
$errorCarga = false;

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esUrlWeb(?string $url): bool
{
    return $url && filter_var($url, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true);
}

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
    <section class="container py-5" style="min-height: 55vh;">
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center bg-white max-w-700 mx-auto">
            <i class="bi bi-exclamation-circle text-warning fs-1 mb-3"></i>
            <h1 class="h4 fw-bold text-dark mb-2">
                <?= $errorCarga ? 'No pudimos cargar la información' : 'Este punto de acopio no está disponible' ?>
            </h1>
            <p class="text-muted small mb-4">
                <?= $errorCarga ? 'Intenta nuevamente más tarde.' : 'El enlace es incorrecto o el punto se encuentra en revisión.' ?>
            </p>
            <div>
                <a href="/puntos-acopio.php" class="btn btn-success btn-sm px-4 rounded-pill">
                    Explorar el directorio
                </a>
            </div>
        </div>
    </section>
<?php else: ?>
    <?php
    $esCampana = $punto['tipo'] === 'campana_mensual';
    $telefono = preg_replace('/\D/', '', $punto['telefono'] ?? '');
    $whatsapp = preg_replace('/\D/', '', $punto['whatsapp'] ?? '');
    if (strlen($whatsapp) === 8) {
        $whatsapp = '506' . $whatsapp;
    }
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
        . rawurlencode($punto['direccion'] . ', Cartago, Costa Rica');
    $fecha = !empty($punto['fecha_verificacion'])
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $punto['fecha_verificacion'])
        : false;
    ?>

    <!-- Encabezado de Ficha Técnica -->
    <div class="bg-white border-bottom py-3 mb-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="/puntos-acopio.php" class="text-decoration-none text-muted">Puntos de Acopio</a></li>
                    <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Ficha Técnica</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="badge <?= $esCampana ? 'bg-warning bg-opacity-10 text-warning-emphasis border border-warning' : 'bg-success bg-opacity-10 text-success border border-success' ?> rounded-pill px-3 py-1 small mb-1 border-opacity-25">
                        <?= $esCampana ? 'Campaña Mensual' : 'Centro Permanente de Acopio' ?>
                    </span>
                    <h1 class="h4 fw-bold text-dark mb-0"><?= escapar($punto['nombre']) ?></h1>
                </div>
                <a href="/puntos-acopio.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Catálogo
                </a>
            </div>
        </div>
    </div>

    <!-- Contenedor General -->
    <section class="container pb-5" style="min-height: 55vh;">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4 p-md-5">
            <div class="row g-4 align-items-start">
                
                <!-- Columna Izquierda: Ubicación, Contacto y Consejos de Visita -->
                <div class="col-lg-4 border-end-lg pe-lg-4 d-flex flex-column h-100">
                    <div class="d-flex align-items-center gap-2 mb-3 text-success">
                        <i class="bi bi-geo-alt-fill fs-5"></i>
                        <h2 class="h6 fw-bold text-dark mb-0">Ubicación y Contacto</h2>
                    </div>

                    <div class="mb-3 small">
                        <span class="text-muted d-block mb-1 fw-semibold" style="font-size: 0.75rem; text-transform: uppercase;">Dirección</span>
                        <p class="text-dark mb-0"><?= escapar($punto['direccion']) ?></p>
                    </div>

                    <?php if (!empty($punto['distrito'])): ?>
                        <div class="mb-3 small">
                            <span class="text-muted d-block mb-1 fw-semibold" style="font-size: 0.75rem; text-transform: uppercase;">Distrito</span>
                            <span class="badge text-bg-light border text-dark"><?= escapar($punto['distrito']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3 small">
                        <span class="text-muted d-block mb-1 fw-semibold" style="font-size: 0.75rem; text-transform: uppercase;">Horario de Atención</span>
                        <p class="text-dark mb-0">
                            <i class="bi bi-clock text-success me-1"></i><?= escapar($punto['horario'] ?: 'Consultar con el centro') ?>
                        </p>
                    </div>

                    <?php if (!empty($punto['telefono'])): ?>
                        <div class="mb-4 small">
                            <span class="text-muted d-block mb-1 fw-semibold" style="font-size: 0.75rem; text-transform: uppercase;">Teléfono</span>
                            <p class="text-dark mb-0">
                                <i class="bi bi-telephone text-primary me-1"></i><?= escapar($punto['telefono']) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <!-- Botones de contacto directos -->
                    <div class="d-flex flex-column gap-2 pt-3 border-top mb-4">
                        <a href="<?= escapar($mapsUrl) ?>" class="btn btn-success btn-sm fw-semibold rounded-pill py-2" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-map-fill me-1"></i> Abrir en Google Maps
                        </a>

                        <?php if (strlen($telefono) === 8): ?>
                            <a href="tel:+506<?= escapar($telefono) ?>" class="btn btn-outline-secondary btn-sm rounded-pill py-2 fw-semibold">
                                <i class="bi bi-telephone-fill me-1 text-primary"></i> Llamar al Centro
                            </a>
                        <?php endif; ?>

                        <?php if (preg_match('/^506[0-9]{8}$/', $whatsapp) === 1): ?>
                            <a href="https://wa.me/<?= escapar($whatsapp) ?>" class="btn btn-outline-success btn-sm rounded-pill py-2 fw-semibold" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-whatsapp me-1"></i> Escribir por WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Bloque de Relleno Útil: Consejos Ciudadanos -->
                    <div class="p-3 bg-light rounded-3 border mt-auto small">
                        <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-check text-success me-1"></i> Recomendación Ciudadana</div>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">
                            Lleva tus envases limpios, secos y debidamente compactados para agilizar el proceso de recepción en el puesto.
                        </p>
                    </div>
                </div>

                <!-- Columna Derecha: Materiales y Requisitos -->
                <div class="col-lg-8 ps-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3 text-success">
                        <i class="bi bi-recycle fs-5"></i>
                        <h2 class="h6 fw-bold text-dark mb-0">Materiales y Condiciones de Recepción</h2>
                    </div>

                    <p class="text-muted small mb-4">
                        Asegúrate de preparar los residuos limpios y separados de acuerdo con las especificaciones del centro.
                    </p>

                    <?php if (empty($punto['materiales'])): ?>
                        <div class="p-4 bg-light rounded-3 text-center text-muted small mb-4">
                            Los materiales autorizados aún no se encuentran registrados.
                        </div>
                    <?php else: ?>
                        <div class="row g-3 mb-4">
                            <?php foreach ($punto['materiales'] as $material): ?>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                            <h3 class="h6 fw-bold text-dark mb-0"><?= escapar($material['nombre']) ?></h3>
                                        </div>
                                        <p class="small text-muted mb-0 ps-4">
                                            <?= escapar($material['condiciones'] ?: 'Entrega limpia, seca y separada.') ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 small text-dark mb-4">
                        <strong><i class="bi bi-lightbulb-fill text-success me-1"></i> Nota importante:</strong>
                        <?= $esCampana
                            ? 'Las campañas mensuales operan únicamente en fechas y horarios puntuales. Te sugerimos llegar con anticipación.'
                            : 'Para entregas comerciales o volúmenes grandes, comunícate previamente por teléfono.' ?>
                    </div>

                    <!-- Pie de la ficha técnica -->
                    <div class="pt-3 border-top small text-muted d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <?php if (esUrlWeb($punto['fuente_url'])): ?>
                                <a href="<?= escapar($punto['fuente_url']) ?>" class="text-success text-decoration-none fw-semibold" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Fuente oficial de datos
                                </a>
                            <?php endif; ?>
                            <?php if ($fecha): ?>
                                <span class="d-block text-muted" style="font-size: 0.75rem;">Verificado el <?= $fecha->format('d/m/Y') ?></span>
                            <?php endif; ?>
                        </div>

                        <a href="/contacto.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 0.75rem;">
                            Reportar error en la ficha
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>