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

function calcularCoordenadasCartago(array $punto, array &$conteoPorZona): array
{
    $texto = mb_strtolower(($punto['distrito'] ?? '') . ' ' . ($punto['nombre'] ?? '') . ' ' . ($punto['direccion'] ?? ''));

    // Coordenadas amplias dentro del mapa de Cartago (viewBox 0 0 640 420)
    $zonas = [
        'tierra blanca' => [375, 95],
        'llano grande'  => [310, 110],
        'carmen'        => [365, 165],
        'san nicol'     => [295, 180],
        'taras'         => [285, 185],
        'occidental'    => [335, 200],
        'oriental'      => [415, 200],
        'los ángeles'   => [430, 195],
        'angeles'       => [430, 195],
        'tec'           => [445, 215],
        'dulce nombre'  => [495, 215],
        'guadalupe'     => [345, 245],
        'arenilla'      => [335, 250],
        'aguacaliente'  => [425, 265],
        'san francisco' => [435, 260],
        'lourdes'       => [465, 275],
        'guarco'        => [330, 265],
        'quebradilla'   => [255, 275],
        'corralillo'    => [185, 345],
    ];

    $baseX = 375;
    $baseY = 205;
    $claveZona = 'centro';

    foreach ($zonas as $clave => $coords) {
        if (str_contains($texto, $clave)) {
            $baseX = $coords[0];
            $baseY = $coords[1];
            $claveZona = $clave;
            break;
        }
    }

    $indice = $conteoPorZona[$claveZona] ?? 0;
    $conteoPorZona[$claveZona] = $indice + 1;

    // Separación amplia para que cada bolita se distinga bien
    $offsets = [
        [0, 0],
        [22, -12],
        [-22, 12],
        [18, 16],
        [-18, -16],
        [30, 4],
    ];
    $desp = $offsets[$indice % count($offsets)];

    return [
        'x' => max(110, min(550, $baseX + $desp[0])),
        'y' => max(65, min(375, $baseY + $desp[1])),
    ];
}

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/models/PuntoAcopio.php';

    $modelo = new PuntoAcopio($conexion);
    $materiales = $modelo->obtenerMateriales();
    $totalPuntos = $modelo->contarActivos();

    $valorTipo = $_GET['tipo'] ?? '';
    if (in_array($valorTipo, ['centro_acopio', 'campana_mensual'], true)) {
        $tipoSeleccionado = $valorTipo;
    }

    $valorBusqueda = trim($_GET['buscar'] ?? '');
    if (strlen($valorBusqueda) > 120) {
        $errorFiltro = 'La búsqueda no puede superar los 120 caracteres.';
    } else {
        $busqueda = $valorBusqueda;
    }

    if ($errorFiltro === '') {
        $puntosCrudos = $modelo->obtenerActivos(null, $busqueda);

        if ($tipoSeleccionado !== '') {
            $puntos = array_values(array_filter($puntosCrudos, static function ($p) use ($tipoSeleccionado) {
                return ($p['tipo'] ?? '') === $tipoSeleccionado;
            }));
        } else {
            $puntos = $puntosCrudos;
        }
    }
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    $errorCarga = true;
}

$conteoZonas = [];
$puntosMapa = [];
foreach ($puntos as $p) {
    $coords = calcularCoordenadasCartago($p, $conteoZonas);
    $nombresMat = [];
    if (!empty($p['materiales']) && is_array($p['materiales'])) {
        foreach ($p['materiales'] as $m) {
            $nombresMat[] = $m['nombre'] ?? '';
        }
    }
    $puntosMapa[] = [
        'id' => (int) ($p['id'] ?? 0),
        'nombre' => $p['nombre'] ?? '',
        'distrito' => $p['distrito'] ?? 'Cantón Central',
        'direccion' => $p['direccion'] ?? '',
        'horario' => $p['horario'] ?: 'Consultar centro',
        'tipo' => $p['tipo'] ?? 'centro_acopio',
        'materiales' => array_filter($nombresMat),
        'x' => $coords['x'],
        'y' => $coords['y'],
    ];
}

require_once __DIR__ . '/views/layouts/header.php';
?>

<link rel="stylesheet" href="/public/css/mapa.css?v=<?= (int) @filemtime(__DIR__ . '/public/css/mapa.css') ?>">

<style>
    .encabezado-directorio-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(21, 115, 71, 0.14), transparent 45%),
            linear-gradient(180deg, #e9f5ee 0%, #f6f7f5 100%);
        border-bottom: 1px solid var(--rc-borde);
    }
    [data-bs-theme="dark"] .encabezado-directorio-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(47, 179, 115, 0.16), transparent 45%),
            linear-gradient(180deg, #17221c 0%, #121619 100%);
        border-bottom-color: #2b3035;
    }
    .tarjeta-punto-rc {
        border-top: 4px solid var(--bs-primary) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .tarjeta-punto-rc.es-campana-rc {
        border-top-color: #d97706 !important;
    }
    .tarjeta-punto-rc:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 22px -10px rgba(13, 74, 46, 0.18) !important;
    }
    .caja-datos-punto-rc {
        background-color: var(--rc-verde-suave);
        border: 1px solid rgba(21, 115, 71, 0.18);
    }
    [data-bs-theme="dark"] .caja-datos-punto-rc {
        background-color: rgba(47, 179, 115, 0.08);
        border-color: rgba(47, 179, 115, 0.22);
    }
    .banner-inclusion-verde {
        background-color: #157347;
        background-image: linear-gradient(90deg, #0d4a2e 0%, #157347 100%);
        color: #ffffff;
    }
</style>

<!-- Encabezado con presencia verde institucional -->
<div class="encabezado-directorio-rc py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success fw-medium">Inicio</a></li>
                <li class="breadcrumb-item active text-secondary" aria-current="page">Puntos de Acopio</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Directorio de Centros y Campañas</h1>
                <p class="text-secondary small mb-0">Explora el mapa interactivo de Cartago o filtra por tipo de establecimiento y distrito.</p>
            </div>
            <?php if (!$errorCarga): ?>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/contacto.php?modo=recoleccion" class="btn btn-outline-success bg-white rounded-pill px-3 py-2 fw-semibold small shadow-sm">
                        <i class="bi bi-truck me-1"></i> Solicitar recolección
                    </a>
                    <div class="px-3 py-2 rounded-pill bg-success text-white fw-semibold small shadow-sm d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill me-1"></i> <?= $totalPuntos ?> puntos registrados
                    </div>
                </div>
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

        <!-- Barra de búsqueda, filtro y accesos rápidos -->
        <div class="card border rounded-4 shadow-sm p-3 p-md-4 bg-white mb-4">
            <form action="/puntos-acopio.php" method="get">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success border-end-0"><i class="bi bi-search"></i></span>
                            <input
                                type="search"
                                id="buscar"
                                name="buscar"
                                class="form-control border-start-0"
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
                            <button type="submit" class="btn btn-success w-100 fw-semibold rounded-pill">
                                Filtrar
                            </button>
                            <a href="/puntos-acopio.php" class="btn btn-outline-success rounded-pill px-3" title="Limpiar filtros">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filtros rápidos por tipo -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top small">
                    <span class="text-secondary fw-medium me-1">Vista rápida:</span>
                    <a href="/puntos-acopio.php<?= $busqueda !== '' ? '?buscar=' . urlencode($busqueda) : '' ?>"
                       class="btn btn-sm rounded-pill px-3 <?= $tipoSeleccionado === '' ? 'btn-success fw-semibold' : 'btn-outline-success' ?>">
                        Todos
                    </a>
                    <a href="/puntos-acopio.php?tipo=centro_acopio<?= $busqueda !== '' ? '&buscar=' . urlencode($busqueda) : '' ?>"
                       class="btn btn-sm rounded-pill px-3 <?= $tipoSeleccionado === 'centro_acopio' ? 'btn-success fw-semibold' : 'btn-outline-success' ?>">
                        Centros fijos
                    </a>
                    <a href="/puntos-acopio.php?tipo=campana_mensual<?= $busqueda !== '' ? '&buscar=' . urlencode($busqueda) : '' ?>"
                       class="btn btn-sm rounded-pill px-3 <?= $tipoSeleccionado === 'campana_mensual' ? 'btn-success fw-semibold' : 'btn-outline-success' ?>">
                        Campañas mensuales
                    </a>
                </div>
            </form>
        </div>

        <?php if ($errorFiltro !== ''): ?>
            <div class="alert alert-warning rounded-3 shadow-sm" role="alert">
                <?= escapar($errorFiltro) ?>
            </div>

        <?php elseif (empty($puntos)): ?>
            <div class="card border rounded-4 shadow-sm bg-white text-center p-5">
                <i class="bi bi-search fs-1 text-success opacity-50 mb-3"></i>
                <h2 class="h5 fw-bold mb-2">No encontramos resultados</h2>
                <p class="text-secondary small mb-3">Prueba seleccionando otra categoría o limpiando los filtros.</p>
                <div>
                    <a href="/puntos-acopio.php" class="btn btn-success btn-sm px-4 rounded-pill fw-semibold">Ver todos los puntos</a>
                </div>
            </div>

        <?php else: ?>

            <!-- Mapa interactivo ampliado de Cartago con bolitas flotantes -->
            <div class="card border rounded-4 shadow-sm bg-white p-3 p-md-4 mb-5">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-map-fill text-success me-1"></i> Mapa interactivo · Cartago, Costa Rica
                        </h2>
                        <p class="small text-secondary mb-0">Haz clic o pasa el cursor sobre cualquier bolita para ver el centro o campaña.</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 small">
                        <span class="d-inline-flex align-items-center gap-1 fw-medium">
                            <span class="rounded-circle d-inline-block" style="width: 11px; height: 11px; background-color: #14532d;"></span>
                            Centro fijo
                        </span>
                        <span class="d-inline-flex align-items-center gap-1 fw-medium">
                            <span class="rounded-circle d-inline-block" style="width: 11px; height: 11px; background-color: #f59e0b;"></span>
                            Campaña mensual
                        </span>
                    </div>
                </div>

                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-7">
                        <div class="contenedor-mapa-cartago p-2 p-sm-3 h-100 d-flex align-items-center justify-content-center">
                            <svg viewBox="0 0 640 420" class="w-100" style="max-height: 375px;" role="img" aria-label="Mapa ampliado del cantón de Cartago con puntos de reciclaje y referencia en Costa Rica">
                                <!-- Mini referencia de Costa Rica en la esquina superior izquierda -->
                                <g transform="translate(18, 16) scale(0.24)" opacity="0.9">
                                    <rect x="0" y="0" width="245" height="220" rx="18" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.35)" stroke-width="4" />
                                    <path
                                        d="M 95 22 L 112 34 L 126 30 L 140 42 L 158 46 L 178 64 L 200 88 L 218 112 L 232 138 L 222 152 L 198 140 L 178 134 L 156 128 L 134 118 L 112 108 L 92 114 L 74 126 L 58 116 L 68 98 L 54 84 L 30 78 L 18 70 L 26 58 L 52 60 L 72 52 L 84 36 Z"
                                        fill="rgba(255,255,255,0.22)"
                                        stroke="rgba(255,255,255,0.8)"
                                        stroke-width="4"
                                    />
                                    <polygon points="132,96 164,94 172,114 142,118" fill="#4ade80" stroke="#ffffff" stroke-width="3" />
                                    <text x="122" y="196" text-anchor="middle" fill="#ffffff" font-size="24" font-weight="700">Costa Rica</text>
                                </g>

                                <!-- Mapa ampliado del cantón de Cartago -->
                                <path
                                    class="provincia-cartago-mapa"
                                    d="M 275 45
                                       L 365 40
                                       L 435 75
                                       L 465 135
                                       L 525 178
                                       L 555 225
                                       L 515 292
                                       L 445 318
                                       L 365 305
                                       L 295 330
                                       L 225 385
                                       L 135 372
                                       L 122 308
                                       L 192 262
                                       L 235 215
                                       L 252 152 Z"
                                />

                                <!-- Ejes viales referenciales amplios -->
                                <path class="ruta-referencia-cartago" d="M 250 195 Q 375 215 525 225" />
                                <path class="ruta-referencia-cartago" d="M 365 65 Q 375 205 420 300" />
                                <path class="ruta-referencia-cartago" d="M 165 345 Q 265 275 360 215" />

                                <!-- Etiquetas de zonas repartidas con espacio -->
                                <text x="352" y="72" class="etiqueta-zona-mapa">Tierra Blanca</text>
                                <text x="275" y="132" class="etiqueta-zona-mapa">Llano Grande</text>
                                <text x="235" y="172" class="etiqueta-zona-mapa">San Nicolás</text>
                                <text x="342" y="188" class="etiqueta-zona-mapa">Cartago Centro</text>
                                <text x="478" y="198" class="etiqueta-zona-mapa">Dulce Nombre</text>
                                <text x="305" y="255" class="etiqueta-zona-mapa">Guadalupe</text>
                                <text x="415" y="292" class="etiqueta-zona-mapa">Aguacaliente</text>
                                <text x="155" y="355" class="etiqueta-zona-mapa">Corralillo</text>

                                <!-- Bolitas de los centros/campañas -->
                                <?php foreach ($puntosMapa as $idx => $pm): ?>
                                    <?php
                                    $esCamp = $pm['tipo'] === 'campana_mensual';
                                    $colorBolita = $esCamp ? '#f59e0b' : '#14532d';
                                    ?>
                                    <g
                                        class="bolita-centro-mapa <?= $idx === 0 ? 'activa' : '' ?>"
                                        data-punto-idx="<?= $idx ?>"
                                        tabindex="0"
                                        role="button"
                                        aria-label="<?= escapar($pm['nombre']) ?> (<?= escapar($pm['distrito']) ?>)"
                                    >
                                        <circle
                                            cx="<?= $pm['x'] ?>"
                                            cy="<?= $pm['y'] ?>"
                                            r="11"
                                            fill="#ffffff"
                                            class="bolita-halo"
                                        />
                                        <circle
                                            cx="<?= $pm['x'] ?>"
                                            cy="<?= $pm['y'] ?>"
                                            r="7.5"
                                            fill="<?= $colorBolita ?>"
                                            stroke="#ffffff"
                                            stroke-width="2.2"
                                        />
                                    </g>
                                <?php endforeach; ?>
                            </svg>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <?php $inicial = $puntosMapa[0]; ?>
                        <div class="rounded-4 p-4 tarjeta-detalle-mapa h-100 d-flex flex-column justify-content-between" id="panelDetalleMapa">
                            <div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <span id="mapaTipoBadge" class="badge rounded-pill px-3 py-1 small <?= $inicial['tipo'] === 'campana_mensual' ? 'bg-warning bg-opacity-15 text-warning-emphasis border border-warning border-opacity-25' : 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' ?>">
                                        <?= $inicial['tipo'] === 'campana_mensual' ? 'Campaña Mensual' : 'Centro Fijo' ?>
                                    </span>
                                    <span id="mapaDistrito" class="small fw-semibold text-secondary">
                                        <?= escapar($inicial['distrito']) ?>
                                    </span>
                                </div>

                                <h3 id="mapaNombre" class="h5 fw-bold mb-2">
                                    <?= escapar($inicial['nombre']) ?>
                                </h3>

                                <p id="mapaDireccion" class="small text-secondary mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= escapar($inicial['direccion']) ?>
                                </p>

                                <p id="mapaHorario" class="small text-secondary mb-3">
                                    <i class="bi bi-clock-fill text-success me-1"></i><strong>Horario:</strong> <?= escapar($inicial['horario']) ?>
                                </p>

                                <div class="mb-3">
                                    <span class="text-secondary d-block mb-1" style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase;">
                                        Materiales aceptados:
                                    </span>
                                    <div id="mapaMateriales" class="d-flex flex-wrap gap-1">
                                        <?php if (!empty($inicial['materiales'])): ?>
                                            <?php foreach ($inicial['materiales'] as $matNombre): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                                    <?= escapar($matNombre) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="small text-secondary">Consultar recepción</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-top">
                                <a id="mapaEnlaceFicha" href="/punto-acopio.php?id=<?= (int) $inicial['id'] ?>" class="btn btn-success btn-sm w-100 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-eye me-1"></i> Abrir ficha técnica completa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-success small fw-bold text-uppercase tracking-wide">Listado del Directorio</span>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                    <?= count($puntos) ?> mostrados
                </span>
            </div>

            <!-- Grilla de Tarjetas -->
            <div class="row g-4 mb-5">
                <?php foreach ($puntos as $punto): ?>
                    <?php $esCampana = ($punto['tipo'] ?? '') === 'campana_mensual'; ?>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border shadow-sm rounded-4 bg-white tarjeta-punto-rc <?= $esCampana ? 'es-campana-rc' : '' ?> d-flex flex-column">
                            <div class="px-4 pt-3 pb-2 d-flex align-items-center justify-content-between gap-2">
                                <?php if ($esCampana): ?>
                                    <span class="badge bg-warning bg-opacity-15 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-3 py-1 small">
                                        <i class="bi bi-truck me-1"></i> Campaña Mensual
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 small">
                                        <i class="bi bi-buildings me-1"></i> Centro Fijo
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($punto['distrito'])): ?>
                                    <span class="small fw-semibold text-secondary">
                                        <?= escapar($punto['distrito']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="px-4 pb-3 flex-grow-1">
                                <h2 class="h5 fw-bold mb-2">
                                    <?= escapar($punto['nombre']) ?>
                                </h2>

                                <p class="text-secondary small mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    <?= escapar($punto['direccion']) ?>
                                </p>

                                <div class="p-3 rounded-3 caja-datos-punto-rc small mb-3">
                                    <div class="mb-1">
                                        <i class="bi bi-clock-fill me-1 text-success"></i>
                                        <strong>Horario:</strong> <span class="text-secondary"><?= escapar($punto['horario'] ?: 'Consultar centro') ?></span>
                                    </div>
                                    <?php if (!empty($punto['telefono'])): ?>
                                        <div>
                                            <i class="bi bi-telephone-fill me-1 text-success"></i>
                                            <strong>Tel:</strong> <span class="text-secondary"><?= escapar($punto['telefono']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <span class="text-secondary d-block mb-2" style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                                        Materiales que recibe:
                                    </span>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if (!empty($punto['materiales'])): ?>
                                            <?php foreach ($punto['materiales'] as $material): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-check2 me-1"></i><?= escapar($material['nombre']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-secondary small">Consultar recepción</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="px-4 pb-4 pt-2 mt-auto">
                                <a href="/punto-acopio.php?id=<?= (int) $punto['id'] ?>" class="btn btn-success btn-sm w-100 py-2 fw-semibold rounded-pill">
                                    <i class="bi bi-eye me-1"></i> Ver Ficha Técnica
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Banner inferior institucional con degradado verde -->
            <div class="rounded-4 banner-inclusion-verde p-4 p-md-5 shadow-sm">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="h5 fw-bold text-white mb-2">¿Necesitas recolección a domicilio o registrar un nuevo centro en Cartago?</h2>
                        <p class="text-white-50 small mb-0">
                            Completa una solicitud digital con tus materiales y distrito o reporta un nuevo punto de acopio en el cantón.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="/contacto.php?modo=recoleccion" class="btn btn-light text-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                            Solicitar Recolección
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<script>
    window.RC_PUNTOS_MAPA = <?= json_encode($puntosMapa, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
<script src="/public/js/mapa.js?v=<?= (int) @filemtime(__DIR__ . '/public/js/mapa.js') ?>"></script>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>