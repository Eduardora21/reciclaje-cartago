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

<style>
    .encabezado-ficha-rc {
        background:
            radial-gradient(circle at 92% 20%, rgba(21, 115, 71, 0.16), transparent 45%),
            linear-gradient(180deg, #e8f5ee 0%, #f6f7f5 100%);
        border-bottom: 1px solid var(--rc-borde);
    }
    [data-bs-theme="dark"] .encabezado-ficha-rc {
        background:
            radial-gradient(circle at 92% 20%, rgba(47, 179, 115, 0.18), transparent 45%),
            linear-gradient(180deg, #17221c 0%, #121619 100%);
        border-bottom-color: #2b3035;
    }
    .panel-contacto-verde-rc {
        background-color: var(--rc-verde-suave);
        border: 1px solid rgba(21, 115, 71, 0.22);
        border-top: 4px solid var(--bs-primary);
    }
    [data-bs-theme="dark"] .panel-contacto-verde-rc {
        background-color: rgba(47, 179, 115, 0.08);
        border-color: rgba(47, 179, 115, 0.25);
        border-top-color: #2fb373;
    }
    .tarjeta-material-ficha {
        border-top: 3px solid var(--bs-primary) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .tarjeta-material-ficha:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -8px rgba(13, 74, 46, 0.16) !important;
    }
    .cinta-ficha-verde {
        background-color: #157347;
        background-image: linear-gradient(90deg, #0d4a2e 0%, #157347 100%);
        color: #ffffff;
    }
</style>

<?php if ($errorCarga || $punto === null): ?>
    <section class="container py-5" style="min-height: 55vh;">
        <div class="card border shadow-sm rounded-4 p-5 text-center bg-white max-w-700 mx-auto">
            <i class="bi bi-exclamation-circle text-warning fs-1 mb-3"></i>
            <h1 class="h4 fw-bold mb-2">
                <?= $errorCarga ? 'No pudimos cargar la información' : 'Este punto de acopio no está disponible' ?>
            </h1>
            <p class="text-secondary small mb-4">
                <?= $errorCarga ? 'Intenta nuevamente más tarde.' : 'El enlace es incorrecto o el punto se encuentra en revisión.' ?>
            </p>
            <div>
                <a href="/puntos-acopio.php" class="btn btn-success btn-sm px-4 rounded-pill fw-semibold">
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
    $listaMateriales = is_array($punto['materiales'] ?? null) ? $punto['materiales'] : [];
    ?>

    <!-- Encabezado con presencia verde institucional -->
    <div class="encabezado-ficha-rc py-4 mb-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success fw-medium">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="/puntos-acopio.php" class="text-decoration-none text-success fw-medium">Puntos de Acopio</a></li>
                    <li class="breadcrumb-item active text-secondary" aria-current="page">Ficha Técnica</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge <?= $esCampana ? 'bg-warning bg-opacity-20 text-warning-emphasis border border-warning' : 'bg-success text-white' ?> rounded-pill px-3 py-1 small border-opacity-25">
                            <i class="bi <?= $esCampana ? 'bi-truck' : 'bi-buildings' ?> me-1"></i>
                            <?= $esCampana ? 'Campaña Mensual' : 'Centro Permanente de Acopio' ?>
                        </span>
                        <?php if (!empty($punto['distrito'])): ?>
                            <span class="badge bg-white text-success border border-success border-opacity-25 rounded-pill px-3 py-1 small">
                                <i class="bi bi-pin-map me-1"></i><?= escapar($punto['distrito']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <h1 class="h3 fw-bold mb-0"><?= escapar($punto['nombre']) ?></h1>
                </div>

                <a href="/puntos-acopio.php" class="btn btn-success btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Catálogo
                </a>
            </div>
        </div>
    </div>

    <!-- Contenedor General -->
    <section class="container pb-4">
        <div class="card border shadow-sm rounded-4 bg-white p-4 p-md-5 mb-4">
            <div class="row g-4 align-items-start">

                <!-- Columna Izquierda: Panel Verde de Ubicación y Contacto -->
                <div class="col-lg-4">
                    <div class="rounded-4 p-4 panel-contacto-verde-rc h-100 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-3 text-success">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                            <h2 class="h6 fw-bold mb-0">Ubicación y Contacto</h2>
                        </div>

                        <div class="mb-3 small">
                            <span class="text-success d-block mb-1 fw-bold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Dirección</span>
                            <p class="mb-0 fw-medium"><?= escapar($punto['direccion']) ?></p>
                        </div>

                        <?php if (!empty($punto['distrito'])): ?>
                            <div class="mb-3 small">
                                <span class="text-success d-block mb-1 fw-bold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Distrito</span>
                                <span class="badge bg-white text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                    <?= escapar($punto['distrito']) ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3 small">
                            <span class="text-success d-block mb-1 fw-bold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Horario de Atención</span>
                            <p class="mb-0 text-secondary">
                                <i class="bi bi-clock-fill text-success me-1"></i><?= escapar($punto['horario'] ?: 'Consultar con el centro') ?>
                            </p>
                        </div>

                        <?php if (!empty($punto['telefono'])): ?>
                            <div class="mb-4 small">
                                <span class="text-success d-block mb-1 fw-bold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Teléfono</span>
                                <p class="mb-0 text-secondary">
                                    <i class="bi bi-telephone-fill text-success me-1"></i><?= escapar($punto['telefono']) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Botones de contacto directos -->
                        <div class="d-flex flex-column gap-2 pt-3 border-top border-success border-opacity-15 mb-4">
                            <a href="<?= escapar($mapsUrl) ?>" class="btn btn-success btn-sm fw-semibold rounded-pill py-2 shadow-sm" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-map-fill me-1"></i> Abrir en Google Maps
                            </a>

                            <?php if (strlen($telefono) === 8): ?>
                                <a href="tel:+506<?= escapar($telefono) ?>" class="btn btn-outline-success btn-sm rounded-pill py-2 fw-semibold bg-white">
                                    <i class="bi bi-telephone-fill me-1"></i> Llamar al Centro
                                </a>
                            <?php endif; ?>

                            <?php if (preg_match('/^506[0-9]{8}$/', $whatsapp) === 1): ?>
                                <a href="https://wa.me/<?= escapar($whatsapp) ?>" class="btn btn-outline-success btn-sm rounded-pill py-2 fw-semibold bg-white" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-whatsapp me-1"></i> Escribir por WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Recomendación Ciudadana -->
                        <div class="p-3 bg-white rounded-3 border border-success border-opacity-20 mt-auto small">
                            <div class="fw-bold text-success mb-1"><i class="bi bi-shield-check me-1"></i> Recomendación Ciudadana</div>
                            <p class="text-secondary mb-0" style="font-size: 0.8rem;">
                                Lleva tus envases limpios, secos y debidamente compactados para agilizar la recepción en el punto.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Materiales y Requisitos -->
                <div class="col-lg-8 ps-lg-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2 text-success">
                            <i class="bi bi-recycle fs-5"></i>
                            <h2 class="h5 fw-bold mb-0">Materiales y Condiciones de Recepción</h2>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 small">
                            <?= count($listaMateriales) ?> <?= count($listaMateriales) === 1 ? 'material registrado' : 'materiales registrados' ?>
                        </span>
                    </div>

                    <p class="text-secondary small mb-4">
                        Asegúrate de preparar los residuos limpios y separados de acuerdo con las especificaciones del centro.
                    </p>

                    <?php if (empty($listaMateriales)): ?>
                        <div class="p-4 bg-light rounded-3 border text-center text-secondary small mb-4">
                            Los materiales autorizados aún no se encuentran registrados.
                        </div>
                    <?php else: ?>
                        <div class="row g-3 mb-4">
                            <?php foreach ($listaMateriales as $material): ?>
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-3 border tarjeta-material-ficha h-100 shadow-sm">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                            <h3 class="h6 fw-bold mb-0"><?= escapar($material['nombre']) ?></h3>
                                        </div>
                                        <p class="small text-secondary mb-0 ps-4">
                                            <?= escapar($material['condiciones'] ?: 'Entrega limpia, seca y separada.') ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 small mb-4">
                        <strong class="text-success"><i class="bi bi-lightbulb-fill me-1"></i> Nota importante:</strong>
                        <span class="text-secondary">
                            <?= $esCampana
                                ? 'Las campañas mensuales operan únicamente en fechas y horarios puntuales. Te sugerimos llegar con anticipación.'
                                : 'Para entregas comerciales o volúmenes grandes, comunícate previamente por teléfono.' ?>
                        </span>
                    </div>

                    <!-- Pie de la ficha técnica -->
                    <div class="pt-3 border-top small text-secondary d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <?php if (esUrlWeb($punto['fuente_url'] ?? null)): ?>
                                <a href="<?= escapar($punto['fuente_url']) ?>" class="text-success text-decoration-none fw-semibold" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Fuente oficial de datos
                                </a>
                            <?php endif; ?>
                            <?php if ($fecha): ?>
                                <span class="d-block text-secondary" style="font-size: 0.75rem;">Verificado el <?= $fecha->format('d/m/Y') ?></span>
                            <?php endif; ?>
                        </div>

                        <a href="/contacto.php" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                            Reportar error en la ficha
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Cinta inferior con degradado verde para cerrar el espacio antes del footer -->
    <section class="cinta-ficha-verde py-4">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h6 fw-bold text-white mb-1">¿Buscas otro centro o campaña en Cartago?</h2>
                <p class="small text-white-50 mb-0">Revisa el directorio completo o avísanos si algún dato de este punto cambió.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="/puntos-acopio.php" class="btn btn-light text-success btn-sm rounded-pill px-4 py-2 fw-bold shadow-sm">
                    Ver todos los puntos
                </a>
                <a href="/contacto.php" class="btn btn-outline-light btn-sm rounded-pill px-4 py-2 fw-semibold">
                    Contactar
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>