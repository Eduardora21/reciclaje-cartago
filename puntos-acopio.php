<?php
$tituloPagina = 'Directorio de Acopio | Reciclaje Cartago';
$puntos = [];
$materiales = [];
$totalPuntos = 0;
$tipoSeleccionado = '';
$busqueda = '';
$errorCarga = false;
$errorFiltro = '';

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $materiales = $modelo->obtenerMateriales();
    $totalPuntos = $modelo->contarActivos();

    // Validamos el tipo seleccionado (centro_acopio o campana_mensual)
    $valorTipo = $_GET['tipo'] ?? '';
    if (in_array($valorTipo, ['centro_acopio', 'campana_mensual'], true)) {
        $tipoSeleccionado = $valorTipo;
    }

    // Validamos el texto de búsqueda (nombre, dirección o distrito)
    $valorBusqueda = trim($_GET['buscar'] ?? '');
    if (strlen($valorBusqueda) > 120) {
        $errorFiltro = 'La búsqueda no puede superar los 120 caracteres.';
    } else {
        $busqueda = $valorBusqueda;
    }

    if ($errorFiltro === '') {
        // Obtenemos todos los puntos activos usando el modelo
        $puntosCrudos = $modelo->obtenerActivos(null, $busqueda);

        // Filtramos en memoria por tipo si se seleccionó uno específico
        if ($tipoSeleccionado !== '') {
            $puntos = array_filter($puntosCrudos, static function($p) use ($tipoSeleccionado) {
                return ($p['tipo'] ?? '') === $tipoSeleccionado;
            });
            // Reindexar el array
            $puntos = array_values($puntos);
        } else {
            $puntos = $puntosCrudos;
        }
    }
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    $errorCarga = true;
}

require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Encabezado Institucional -->
<div class="bg-white border-bottom py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Inicio</a></li>
                <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Puntos de Acopio</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">Directorio de Centros y Campañas</h1>
                <p class="text-muted small mb-0">Filtra por tipo de establecimiento o zona para ubicar tu punto en Cartago.</p>
            </div>
            <?php if (!$errorCarga): ?>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fs-6">
                    <i class="bi bi-geo-alt-fill me-1"></i> <?= $totalPuntos ?> puntos registrados
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="container pb-5">
    <?php if ($errorCarga): ?>
        <div class="alert alert-danger d-flex align-items-center rounded-3 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>No pudimos sincronizar el catálogo con la base de datos municipal.</div>
        </div>
    <?php else: ?>

        <!-- Barra de Búsqueda y Filtro por Tipo de Establecimiento -->
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-4">
            <form action="/puntos-acopio.php" method="get">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                            <input
                                type="search"
                                id="buscar"
                                name="buscar"
                                class="form-control bg-light border-start-0"
                                placeholder="Buscar por nombre, distrito o dirección..."
                                maxlength="120"
                                value="<?= escapar($busqueda) ?>"
                            >
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <select id="tipo" name="tipo" class="form-select">
                            <option value="">Todos los establecimientos</option>
                            <option value="centro_acopio" <?= $tipoSeleccionado === 'centro_acopio' ? 'selected' : '' ?>>Centros Fijos Permanentes</option>
                            <option value="campana_mensual" <?= $tipoSeleccionado === 'campana_mensual' ? 'selected' : '' ?>>Campañas Mensuales / Móviles</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success w-100 fw-semibold">
                                Filtrar
                            </button>
                            <a href="/puntos-acopio.php" class="btn btn-outline-secondary px-3" title="Limpiar filtros">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($errorFiltro !== ''): ?>
            <div class="alert alert-warning rounded-3 shadow-sm" role="alert">
                <?= escapar($errorFiltro) ?>
            </div>

        <?elseif (empty($puntos)): ?>
            <div class="card border-0 shadow-sm rounded-3 bg-white text-center p-5">
                <i class="bi bi-search fs-1 text-muted opacity-50 mb-3"></i>
                <h2 class="h5 fw-bold text-dark mb-2">No encontramos resultados</h2>
                <p class="text-muted small mb-3">Prueba seleccionando otra categoría o limpiando los filtros.</p>
                <a href="/puntos-acopio.php" class="btn btn-success btn-sm px-4 rounded-pill">Ver todos</a>
            </div>

        <?php else: ?>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-semibold text-uppercase">Resultados del Directorio</span>
                <span class="badge text-bg-light border text-secondary"><?= count($puntos) ?> mostrados</span>
            </div>

            <!-- Grilla de Tarjetas -->
            <div class="row g-4 mb-5">
                <?php foreach ($puntos as $punto): ?>
                    <?php
                    $esCampana = ($punto['tipo'] ?? '') === 'campana_mensual';
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 bg-white tarjeta-hover d-flex flex-column">
                            <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2 bg-light bg-opacity-50">
                                <?php if ($esCampana): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-2.5 py-1 small">
                                        <i class="bi bi-truck me-1"></i> Campaña Mensual
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1 small">
                                        <i class="bi bi-buildings me-1"></i> Centro Fijo
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($punto['distrito'])): ?>
                                    <span class="badge text-bg-light border text-muted small">
                                        <?= escapar($punto['distrito']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="p-4 flex-grow-1">
                                <h3 class="h5 fw-bold text-dark mb-2">
                                    <?= escapar($punto['nombre']) ?>
                                </h3>

                                <p class="text-secondary small mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    <?= escapar($punto['direccion']) ?>
                                </p>

                                <div class="p-3 bg-light rounded-2 border small mb-3">
                                    <div class="text-muted mb-1">
                                        <i class="bi bi-clock me-1 text-success"></i>
                                        <strong>Horario:</strong> <?= escapar($punto['horario'] ?: 'Consultar centro') ?>
                                    </div>
                                    <?php if (!empty($punto['telefono'])): ?>
                                        <div class="text-muted">
                                            <i class="bi bi-telephone me-1 text-primary"></i>
                                            <strong>Tel:</strong> <?= escapar($punto['telefono']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <span class="text-muted d-block mb-1" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">Materiales que recibe:</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if (!empty($punto['materiales'])): ?>
                                            <?php foreach ($punto['materiales'] as $material): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 small px-2 py-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-check me-0"></i><?= escapar($material['nombre']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted small">Consultar recepción</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light border-top mt-auto text-center">
                                <a href="/punto-acopio.php?id=<?= (int) $punto['id'] ?>" class="btn btn-outline-success btn-sm px-4 fw-semibold rounded-pill">
                                    <i class="bi bi-eye me-1"></i> Ver Ficha Técnica
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Sección inferior institucional -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5 mt-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="h5 fw-bold text-dark mb-2">¿Gestionas un nuevo centro de acopio en Cartago?</h3>
                        <p class="text-muted small mb-0">Si eres representante de una organización municipal o comunitaria y deseas incorporar tu punto de recolección al directorio oficial del proyecto, contáctanos.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="/contacto.php" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                            Solicitar Inclusión
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>