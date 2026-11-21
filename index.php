<?php
$tituloPagina = 'Reciclaje Cartago | Gestión de Residuos y Centros de Acopio';

require __DIR__ . '/config/database.php';

function escaparIndex(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function calcularCoordenadasCartagoIndex(array $punto, array &$conteoPorZona): array
{
    $texto = mb_strtolower(($punto['distrito'] ?? '') . ' ' . ($punto['nombre'] ?? '') . ' ' . ($punto['direccion'] ?? ''));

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
    $totalPuntos = (int) $conexion->query('SELECT COUNT(*) FROM puntos_acopio WHERE activo = 1')->fetchColumn();
    $totalMateriales = (int) $conexion->query('SELECT COUNT(*) FROM materiales')->fetchColumn();

    $stmtCarrusel = $conexion->query('SELECT id, nombre, direccion, horario, tipo, distrito FROM puntos_acopio WHERE activo = 1 ORDER BY tipo DESC, RAND() LIMIT 8');
    $centrosCarrusel = $stmtCarrusel->fetchAll(PDO::FETCH_ASSOC);

    $stmtMapa = $conexion->query('SELECT id, nombre, direccion, horario, tipo, distrito FROM puntos_acopio WHERE activo = 1 ORDER BY nombre ASC');
    $puntosBaseMapa = $stmtMapa->fetchAll(PDO::FETCH_ASSOC);
    $centrosCinta = $puntosBaseMapa;
} catch (Exception $e) {
    $totalPuntos = 3;
    $totalMateriales = 5;
    $centrosCarrusel = [];
    $puntosBaseMapa = [];
    $centrosCinta = [];
}

$conteoZonasIndex = [];
$puntosMapaIndex = [];
foreach ($puntosBaseMapa as $p) {
    $coords = calcularCoordenadasCartagoIndex($p, $conteoZonasIndex);
    $puntosMapaIndex[] = [
        'id' => (int) ($p['id'] ?? 0),
        'nombre' => $p['nombre'] ?? '',
        'distrito' => $p['distrito'] ?? 'Cantón Central',
        'direccion' => $p['direccion'] ?? '',
        'horario' => $p['horario'] ?: 'Consultar centro',
        'tipo' => $p['tipo'] ?? 'centro_acopio',
        'materiales' => [],
        'x' => $coords['x'],
        'y' => $coords['y'],
    ];
}

$guiasMateriales = [
    'papel' => [
        'titulo' => 'Papel y cartón',
        'badge' => 'Seco y limpio',
        'si_reciben' => 'Cajas de cartón desarmadas, papel de oficina, periódicos, revistas y cuadernos sin espiral metálico.',
        'no_reciben' => 'Cartón manchado con grasa o comida (como cajas de pizza usadas), papel higiénico, servilletas o papel plastificado.',
        'tip' => 'Aplana las cajas y amárralas; ocupan mucho menos espacio en el transporte y la recepción.'
    ],
    'plasticos' => [
        'titulo' => 'Plásticos (#1 y #2)',
        'badge' => 'Enjuagados',
        'si_reciben' => 'Botellas de bebidas (PET #1) y envases de limpieza o lácteos (PEAD #2) limpios y sin restos.',
        'no_reciben' => 'Empaques metalizados de snacks, duroport/estereofón, bolsas muy sucias o plásticos sin identificar.',
        'tip' => 'Enjuaga con poca agua, escurre bien y aplasta las botellas antes de llevarlas.'
    ],
    'vidrio' => [
        'titulo' => 'Vidrio',
        'badge' => 'Sin tapas',
        'si_reciben' => 'Botellas y frascos de alimentos o bebidas limpios y enjuagados, sin tapas metálicas ni plásticas.',
        'no_reciben' => 'Vidrio de ventana, espejos, bombillos, tubos fluorescentes, cerámica, porcelana o vidrio roto suelto.',
        'tip' => 'Revisa que no queden restos líquidos ni alimentos en el fondo del frasco.'
    ],
    'metales' => [
        'titulo' => 'Aluminio y hojalata',
        'badge' => 'Compactados',
        'si_reciben' => 'Latas de refresco o cerveza en aluminio y latas de conservas en hojalata limpias y escurridas.',
        'no_reciben' => 'Aerosoles con gas o residuos químicos, pinturas o piezas metálicas pesadas sin clasificar.',
        'tip' => 'Aplastar las latas facilita el almacenamiento en los centros de acopio del cantón.'
    ]
];

$articulosDestacados = [
    [
        'id' => 1,
        'fecha' => '15 de octubre, 2026',
        'imagen' => 'public/img/blog-1.jpg',
        'alt' => 'Separación en casa',
        'titulo' => 'Separar residuos en casa sin complicarte',
        'resumen' => 'Organización práctica de recipientes y fallos frecuentes al empezar.'
    ],
    [
        'id' => 2,
        'fecha' => '22 de octubre, 2026',
        'imagen' => 'public/img/blog-2.jpg',
        'alt' => 'Aceite de cocina',
        'titulo' => 'Aceite usado: por qué no va al fregadero',
        'resumen' => 'Impacto en tuberías y aguas, y cómo guardarlo de forma segura.'
    ],
    [
        'id' => 3,
        'fecha' => '02 de noviembre, 2026',
        'imagen' => 'public/img/blog-3.jpg',
        'alt' => 'Residuos Electrónicos',
        'titulo' => 'Residuos electrónicos y qué hacer con ellos',
        'resumen' => 'Por qué separar cables, cargadores y equipos de la basura común.'
    ]
];

$iconosReciclaje = [
    'bi-recycle',
    'bi-arrow-repeat',
    'bi-tree',
    'bi-globe-americas',
    'bi-leaf',
    'bi-box-seam'
];

require_once __DIR__ . '/views/layouts/header.php';
?>

<link rel="stylesheet" href="/public/css/mapa.css?v=<?= (int) @filemtime(__DIR__ . '/public/css/mapa.css') ?>">

<style>
    .hero-dinamico {
        background:
            radial-gradient(circle at 88% 18%, rgba(21, 115, 71, 0.11), transparent 42%),
            linear-gradient(180deg, #ffffff 0%, #f4f7f5 100%);
        border-bottom: 1px solid var(--rc-borde);
    }
    [data-bs-theme="dark"] .hero-dinamico {
        background:
            radial-gradient(circle at 88% 18%, rgba(47, 179, 115, 0.14), transparent 45%),
            linear-gradient(180deg, #161c21 0%, #121619 100%);
    }
    .panel-resumen-cartago {
        border-radius: 18px;
        border: 1px solid var(--rc-borde);
        background: #ffffff;
        box-shadow: 0 14px 30px -14px rgba(15, 23, 42, 0.14);
    }
    [data-bs-theme="dark"] .panel-resumen-cartago {
        background: #1c2229;
        border-color: #2b3035;
    }
    .pill-filtro-rapido {
        transition: transform 0.15s ease, background-color 0.15s ease;
    }
    .pill-filtro-rapido:hover {
        transform: translateY(-2px);
    }
    .tarjeta-carrusel-verde {
        background-color: #157347 !important;
        background-image: linear-gradient(125deg, #0d4a2e 0%, #157347 62%, #198754 100%) !important;
        color: #ffffff !important;
    }
    .tarjeta-carrusel-verde h3,
    .tarjeta-carrusel-verde p,
    .tarjeta-carrusel-verde strong,
    .tarjeta-carrusel-verde span {
        color: #ffffff !important;
    }
    .tarjeta-carrusel-verde .texto-suave-verde {
        color: rgba(255, 255, 255, 0.85) !important;
    }
    .badge-tipo-verde {
        background-color: rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
    }
    .badge-campana-verde {
        background-color: rgba(253, 230, 138, 0.24) !important;
        color: #fde68a !important;
        border: 1px solid rgba(253, 230, 138, 0.45) !important;
    }
    .cinta-contacto-verde {
        background-color: #157347;
        background-image: linear-gradient(90deg, #0d4a2e 0%, #157347 100%);
        color: #ffffff;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }
</style>

<!-- 1. Hero asimétrico con acceso rápido y panel visual de Cartago -->
<section class="hero-dinamico py-5">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 small fw-semibold text-success mb-3">
                    <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                    Cantón de Cartago · Puntos y campañas ambientales
                </div>

                <h1 class="fw-bold mb-3 tracking-tight" style="font-size: clamp(2.1rem, 3.8vw, 2.95rem); line-height: 1.12;">
                    Reciclar en Cartago empieza por saber <span class="text-success">a dónde ir</span>
                </h1>

                <p class="mb-4" style="line-height: 1.65; max-width: 580px;">
                    Consulta centros de acopio fijos, campañas mensuales por distrito y qué condiciones debe cumplir cada residuo antes de entregarlo.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 mb-4">
                    <a href="/puntos-acopio.php" class="btn btn-success px-4 py-2 rounded-pill fw-semibold shadow-sm">
                        <i class="bi bi-compass me-1"></i> Abrir directorio (<?= $totalPuntos ?>)
                    </a>
                    <a href="/puntos-acopio.php?tipo=campana_mensual" class="btn btn-outline-success px-4 py-2 rounded-pill fw-semibold pill-filtro-rapido">
                        Campañas mensuales
                    </a>
                    <a href="#guia-interactiva" class="btn btn-link text-decoration-none fw-semibold px-2">
                        Revisar materiales
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 pt-3 border-top small">
                    <div>
                        <span class="fw-bold fs-5 text-success"><?= $totalPuntos ?></span>
                        <span class="text-secondary ms-1">puntos activos</span>
                    </div>
                    <div>
                        <span class="fw-bold fs-5"><?= $totalMateriales ?>+</span>
                        <span class="text-secondary ms-1">tipos de residuos</span>
                    </div>
                    <div>
                        <span class="fw-bold fs-5 text-success">Fijos + Móviles</span>
                        <span class="text-secondary ms-1">en distintos distritos</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel-resumen-cartago p-3 p-sm-4">
                    <div class="rounded-3 overflow-hidden position-relative mb-3" style="height: 190px;">
                        <img
                            src="/public/img/cartago-costa-rica.jpg"
                            alt="Gestión ambiental y reciclaje en Cartago"
                            class="w-100 h-100 object-fit-cover"
                            fetchpriority="high"
                        >
                        <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(transparent, rgba(15, 23, 42, 0.82));">
                            <span class="small fw-semibold d-block">Cartago, Costa Rica</span>
                            <span class="small text-white-50">Separación en origen y puntos verificados</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 small">
                        <a href="/puntos-acopio.php?tipo=centro_acopio" class="d-flex justify-content-between align-items-center p-2 rounded-3 text-decoration-none border bg-light pill-filtro-rapido">
                            <span class="fw-semibold"><i class="bi bi-building text-success me-2"></i>Centros de acopio fijos</span>
                            <i class="bi bi-chevron-right text-secondary"></i>
                        </a>
                        <a href="/contacto.php" class="d-flex justify-content-between align-items-center p-2 rounded-3 text-decoration-none border bg-light pill-filtro-rapido">
                            <span class="fw-semibold"><i class="bi bi-plus-circle text-success me-2"></i>Reportar un punto o cambio</span>
                            <i class="bi bi-chevron-right text-secondary"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Carrusel dinámico de 8 centros/campañas con tarjeta verde -->
<?php if (!empty($centrosCarrusel)): ?>
<section class="banda-editorial py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Centros y campañas en rotación</h2>
                <p class="small text-secondary mb-0">Explora <?= count($centrosCarrusel) ?> espacios destacados del cantón o entra a la ficha completa de cada uno.</p>
            </div>
            <a href="/puntos-acopio.php" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                Ver todos los <?= $totalPuntos ?> puntos
            </a>
        </div>

        <div id="carruselCentrosCartago" class="carousel slide border rounded-4 overflow-hidden shadow-sm tarjeta-carrusel-verde" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-inner">
                <?php foreach ($centrosCarrusel as $index => $centro): ?>
                    <?php $esCampana = ($centro['tipo'] ?? '') === 'campana_mensual'; ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="p-4 p-md-5">
                            <div class="row align-items-center g-4">
                                <div class="col-lg-8">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 small">
                                        <span class="badge rounded-pill px-3 py-1 <?= $esCampana ? 'badge-campana-verde' : 'badge-tipo-verde' ?>">
                                            <?= $esCampana ? 'Campaña mensual' : 'Centro fijo' ?>
                                        </span>
                                        <?php if (!empty($centro['distrito'])): ?>
                                            <span class="texto-suave-verde fw-medium">Distrito: <?= htmlspecialchars($centro['distrito']) ?></span>
                                        <?php endif; ?>
                                        <span class="texto-suave-verde ms-auto d-none d-sm-inline">Punto <?= $index + 1 ?> de <?= count($centrosCarrusel) ?></span>
                                    </div>

                                    <h3 class="h4 fw-bold mb-2"><?= htmlspecialchars($centro['nombre']) ?></h3>

                                    <p class="small texto-suave-verde mb-2">
                                        <i class="bi bi-geo-alt-fill me-1"></i><?= htmlspecialchars($centro['direccion']) ?>
                                    </p>
                                    <p class="small texto-suave-verde mb-0">
                                        <i class="bi bi-clock-fill me-1"></i><strong>Horario:</strong> <?= htmlspecialchars($centro['horario'] ?: 'Consultar directamente') ?>
                                    </p>
                                </div>

                                <div class="col-lg-4 text-lg-end">
                                    <a href="/punto-acopio.php?id=<?= (int) $centro['id'] ?>" class="btn btn-light text-success rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                        Ver materiales y ficha <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="px-4 py-3 bg-white border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold" type="button" data-bs-target="#carruselCentrosCartago" data-bs-slide="prev">
                    <i class="bi bi-chevron-left"></i> Anterior
                </button>

                <div class="d-flex flex-wrap gap-1 gap-sm-2 justify-content-center">
                    <?php foreach ($centrosCarrusel as $index => $centro): ?>
                        <button
                            type="button"
                            data-bs-target="#carruselCentrosCartago"
                            data-bs-slide-to="<?= $index ?>"
                            class="btn btn-sm rounded-pill px-2 py-0 <?= $index === 0 ? 'btn-success' : 'btn-outline-secondary' ?>"
                            aria-label="Ir al punto <?= $index + 1 ?>"
                        >
                            <?= $index + 1 ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold" type="button" data-bs-target="#carruselCentrosCartago" data-bs-slide="next">
                    Siguiente <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Guía interactiva por pestañas + Chequeo rápido a todo el ancho de la sección -->
<section id="guia-interactiva" class="banda-suave py-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <h2 class="h4 fw-bold mb-2">¿Cómo preparar cada material?</h2>
                <p class="small text-secondary mb-3">
                    Selecciona una categoría para ver qué se acepta con facilidad y qué suele provocar rechazo en los centros.
                </p>

                <div class="nav flex-lg-column nav-pills gap-2" id="pillsMateriales" role="tablist">
                    <?php $primero = true; foreach ($guiasMateriales as $clave => $item): ?>
                        <button
                            class="nav-link text-start rounded-3 px-3 py-2 fw-semibold border <?= $primero ? 'active' : 'bg-white' ?>"
                            id="tab-<?= $clave ?>"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-<?= $clave ?>"
                            type="button"
                            role="tab"
                        >
                            <?= htmlspecialchars($item['titulo']) ?>
                        </button>
                    <?php $primero = false; endforeach; ?>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="tab-content p-4 p-md-5 rounded-4 bg-white border shadow-sm" id="pillsMaterialesContent">
                    <?php $primero = true; foreach ($guiasMateriales as $clave => $item): ?>
                        <div
                            class="tab-pane fade <?= $primero ? 'show active' : '' ?>"
                            id="pane-<?= $clave ?>"
                            role="tabpanel"
                        >
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <h3 class="h5 fw-bold mb-0"><?= htmlspecialchars($item['titulo']) ?></h3>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                    <?= htmlspecialchars($item['badge']) ?>
                                </span>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-light h-100">
                                        <div class="small fw-bold text-success mb-1"><i class="bi bi-check-circle-fill me-1"></i>Suele recibirse</div>
                                        <p class="small text-secondary mb-0"><?= htmlspecialchars($item['si_reciben']) ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-light h-100">
                                        <div class="small fw-bold text-danger mb-1"><i class="bi bi-x-circle-fill me-1"></i>Evita incluir</div>
                                        <p class="small text-secondary mb-0"><?= htmlspecialchars($item['no_reciben']) ?></p>
                                    </div>
                                </div>
                            </div>

                            <p class="small text-secondary mb-0">
                                <i class="bi bi-lightbulb text-warning me-1"></i><strong>Consejo práctico:</strong> <?= htmlspecialchars($item['tip']) ?>
                            </p>
                        </div>
                    <?php $primero = false; endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Bloque interactivo de chequeo rápido a todo el ancho -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="w-100 p-4 p-md-5 rounded-4 bg-white border shadow-sm" id="comprobadorResiduos">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <span class="small fw-bold text-success d-block mb-1"><i class="bi bi-check2-square me-1"></i>Chequeo rápido</span>
                            <h3 class="h6 fw-bold mb-1">¿Está listo tu material para llevar?</h3>
                            <select id="selectMaterialChequeo" class="form-select form-select-sm mt-2">
                                <option value="Papel y cartón">Papel y cartón</option>
                                <option value="Plásticos (#1 y #2)">Plásticos (#1 y #2)</option>
                                <option value="Vidrio">Vidrio</option>
                                <option value="Aluminio y hojalata">Aluminio y hojalata</option>
                            </select>
                        </div>

                        <div class="col-md-7">
                            <div class="d-flex flex-column gap-2 small mb-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input check-listo-rc" type="checkbox" id="chkLimpio">
                                    <label class="form-check-label" for="chkLimpio">
                                        Está limpio o enjuagado (sin grasa, comida ni líquidos)
                                    </label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input check-listo-rc" type="checkbox" id="chkCondicion">
                                    <label class="form-check-label" for="chkCondicion">
                                        Cumple condición de entrega (seco/escurrido, sin tapas o compactado)
                                    </label>
                                </div>
                            </div>

                            <div id="estadoChequeoResiduo" class="p-2 px-3 rounded-3 bg-light border small text-secondary">
                                Marca ambas condiciones para verificar si tu residuo está listo.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Mapa interactivo de Cartago con bolitas -->
<?php if (!empty($puntosMapaIndex)): ?>
<section class="banda-editorial py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Explora los puntos en el mapa de Cartago</h2>
                <p class="small text-secondary mb-0">Haz clic o pasa el cursor sobre cada bolita para consultar el punto o campaña.</p>
            </div>
            <a href="/puntos-acopio.php" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                Abrir directorio completo
            </a>
        </div>

        <div class="card border rounded-4 shadow-sm bg-white p-3 p-md-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="contenedor-mapa-cartago p-2 p-sm-3 h-100 d-flex align-items-center justify-content-center">
                        <svg viewBox="0 0 640 420" class="w-100" style="max-height: 365px;" role="img" aria-label="Mapa ampliado del cantón de Cartago con puntos de reciclaje y referencia en Costa Rica">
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

                            <path class="ruta-referencia-cartago" d="M 250 195 Q 375 215 525 225" />
                            <path class="ruta-referencia-cartago" d="M 365 65 Q 375 205 420 300" />
                            <path class="ruta-referencia-cartago" d="M 165 345 Q 265 275 360 215" />

                            <text x="352" y="72" class="etiqueta-zona-mapa">Tierra Blanca</text>
                            <text x="275" y="132" class="etiqueta-zona-mapa">Llano Grande</text>
                            <text x="235" y="172" class="etiqueta-zona-mapa">San Nicolás</text>
                            <text x="342" y="188" class="etiqueta-zona-mapa">Cartago Centro</text>
                            <text x="478" y="198" class="etiqueta-zona-mapa">Dulce Nombre</text>
                            <text x="305" y="255" class="etiqueta-zona-mapa">Guadalupe</text>
                            <text x="415" y="292" class="etiqueta-zona-mapa">Aguacaliente</text>
                            <text x="155" y="355" class="etiqueta-zona-mapa">Corralillo</text>

                            <?php foreach ($puntosMapaIndex as $idx => $pm): ?>
                                <?php
                                $esCamp = $pm['tipo'] === 'campana_mensual';
                                $colorBolita = $esCamp ? '#f59e0b' : '#14532d';
                                ?>
                                <g
                                    class="bolita-centro-mapa <?= $idx === 0 ? 'activa' : '' ?>"
                                    data-punto-idx="<?= $idx ?>"
                                    tabindex="0"
                                    role="button"
                                    aria-label="<?= escaparIndex($pm['nombre']) ?> (<?= escaparIndex($pm['distrito']) ?>)"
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
                    <?php $inicialMapa = $puntosMapaIndex[0]; ?>
                    <div class="rounded-4 p-4 tarjeta-detalle-mapa h-100 d-flex flex-column justify-content-between" id="panelDetalleMapa">
                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <span id="mapaTipoBadge" class="badge rounded-pill px-3 py-1 small <?= $inicialMapa['tipo'] === 'campana_mensual' ? 'bg-warning bg-opacity-15 text-warning-emphasis border border-warning border-opacity-25' : 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' ?>">
                                    <?= $inicialMapa['tipo'] === 'campana_mensual' ? 'Campaña Mensual' : 'Centro Fijo' ?>
                                </span>
                                <span id="mapaDistrito" class="small fw-semibold text-secondary">
                                    <?= escaparIndex($inicialMapa['distrito']) ?>
                                </span>
                            </div>

                            <h3 id="mapaNombre" class="h5 fw-bold mb-2">
                                <?= escaparIndex($inicialMapa['nombre']) ?>
                            </h3>

                            <p id="mapaDireccion" class="small text-secondary mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= escaparIndex($inicialMapa['direccion']) ?>
                            </p>

                            <p id="mapaHorario" class="small text-secondary mb-3">
                                <i class="bi bi-clock-fill text-success me-1"></i><strong>Horario:</strong> <?= escaparIndex($inicialMapa['horario']) ?>
                            </p>

                            <div id="mapaMateriales" class="d-flex flex-wrap gap-1 mb-2"></div>
                        </div>

                        <div class="pt-3 border-top">
                            <a id="mapaEnlaceFicha" href="/punto-acopio.php?id=<?= (int) $inicialMapa['id'] ?>" class="btn btn-success btn-sm w-100 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-eye me-1"></i> Abrir ficha técnica completa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Cinta de Contáctenos con degradado verde -->
<section class="cinta-contacto-verde py-4">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="h5 fw-bold text-white mb-1">¿Tienes dudas, sugerencias o deseas reportar un punto en Cartago?</h2>
                <p class="small text-white-50 mb-0">Escríbenos para mantener actualizada la información de centros, horarios y campañas del cantón.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/contacto.php" class="btn btn-light text-success fw-bold rounded-pill px-4 py-2 shadow-sm">
                    <i class="bi bi-envelope-paper me-1"></i> Contáctenos
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 5. Artículos del blog (solo 3 tarjetas con botón Ver artículo) -->
<section class="banda-editorial py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Guías y notas del blog</h2>
                <p class="small text-secondary mb-0">Lecturas cortas para mejorar la separación desde casa.</p>
            </div>
            <a href="/blog.php" class="small fw-semibold text-success text-decoration-none">
                Ver todos los artículos <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($articulosDestacados as $art): ?>
                <div class="col-md-4">
                    <article class="card border rounded-3 h-100 overflow-hidden bg-white tarjeta-hover">
                        <div style="height: 170px; overflow: hidden;">
                            <img src="<?= htmlspecialchars($art['imagen']) ?>" alt="<?= htmlspecialchars($art['alt']) ?>" class="w-100 h-100 object-fit-cover">
                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            <span class="text-secondary small mb-1"><?= htmlspecialchars($art['fecha']) ?></span>
                            <h3 class="h6 fw-bold mb-2">
                                <a href="/articulo.php?id=<?= (int) $art['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($art['titulo']) ?>
                                </a>
                            </h3>
                            <p class="small text-secondary flex-grow-1 mb-3"><?= htmlspecialchars($art['resumen']) ?></p>
                            <div class="mt-auto">
                                <a href="/articulo.php?id=<?= (int) $art['id'] ?>" class="btn btn-outline-success btn-sm rounded-pill w-100 fw-semibold">
                                    Ver artículo <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($centrosCinta)): ?>
<!-- 6. Cinta continua de centros de acopio -->
<section class="rc-marquee-seccion py-4">
    <div class="container mb-3 d-flex flex-wrap justify-content-between align-items-baseline gap-2">
        <div>
            <h2 class="h6 fw-bold text-uppercase tracking-wide mb-0">Centros y campañas en el registro</h2>
            <p class="small text-secondary mb-0">Pasa el cursor sobre la fila para pausar o haz clic en cualquier punto.</p>
        </div>
        <a href="/puntos-acopio.php" class="small fw-semibold text-success text-decoration-none">
            Ver directorio completo <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="rc-marquee-viewport">
        <div class="rc-marquee-track">
            <?php for ($copia = 0; $copia < 2; $copia++): ?>
                <?php foreach ($centrosCinta as $idx => $punto): ?>
                    <?php $iconoClase = $iconosReciclaje[$idx % count($iconosReciclaje)]; ?>
                    <a
                        href="/punto-acopio.php?id=<?= (int) $punto['id'] ?>"
                        class="rc-marquee-item"
                        <?= $copia === 1 ? 'aria-hidden="true" tabindex="-1"' : '' ?>
                    >
                        <span class="rc-marquee-icono">
                            <i class="bi <?= $iconoClase ?>"></i>
                        </span>
                        <span><?= htmlspecialchars($punto['nombre']) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
    window.RC_PUNTOS_MAPA = <?= json_encode($puntosMapaIndex, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    document.addEventListener('DOMContentLoaded', function () {
        const carruselEl = document.getElementById('carruselCentrosCartago');
        if (carruselEl) {
            const botones = carruselEl.querySelectorAll('[data-bs-slide-to]');
            carruselEl.addEventListener('slid.bs.carousel', function (event) {
                botones.forEach(function (btn, idx) {
                    const activo = idx === event.to;
                    btn.classList.toggle('btn-success', activo);
                    btn.classList.toggle('btn-outline-secondary', !activo);
                });
            });
        }

        const selectMat = document.getElementById('selectMaterialChequeo');
        const chkLimpio = document.getElementById('chkLimpio');
        const chkCondicion = document.getElementById('chkCondicion');
        const estadoBox = document.getElementById('estadoChequeoResiduo');

        function actualizarChequeo() {
            if (!selectMat || !chkLimpio || !chkCondicion || !estadoBox) return;
            const nombreMat = selectMat.value;
            if (chkLimpio.checked && chkCondicion.checked) {
                estadoBox.className = 'p-2 px-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 small text-success fw-semibold';
                estadoBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' + nombreMat + ' listo para llevar. <a href="/puntos-acopio.php" class="ms-1 text-success text-decoration-underline">Buscar punto</a>';
            } else if (chkLimpio.checked || chkCondicion.checked) {
                estadoBox.className = 'p-2 px-3 rounded-3 bg-warning bg-opacity-15 border border-warning border-opacity-25 small text-warning-emphasis fw-medium';
                estadoBox.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Falta completar el segundo paso para que ' + nombreMat + ' sea aceptado sin contratiempos.';
            } else {
                estadoBox.className = 'p-2 px-3 rounded-3 bg-light border small text-secondary';
                estadoBox.textContent = 'Marca ambas condiciones para verificar si ' + nombreMat + ' está listo.';
            }
        }

        if (selectMat) selectMat.addEventListener('change', actualizarChequeo);
        if (chkLimpio) chkLimpio.addEventListener('change', actualizarChequeo);
        if (chkCondicion) chkCondicion.addEventListener('change', actualizarChequeo);
    });
</script>
<script src="/public/js/mapa.js?v=<?= (int) @filemtime(__DIR__ . '/public/js/mapa.js') ?>"></script>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>