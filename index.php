<?php
$tituloPagina = 'Reciclaje Cartago | Plataforma Ambiental Ciudadana';

require __DIR__ . '/config/database.php';

// Consultamos datos rápidos y 4 centros de acopio variados para el carrusel
try {
    $totalPuntos = (int) $conexion->query('SELECT COUNT(*) FROM puntos_acopio WHERE activo = 1')->fetchColumn();
    $totalMateriales = (int) $conexion->query('SELECT COUNT(*) FROM materiales')->fetchColumn();

    // Extraemos 4 puntos activos asegurando variedad (mezclando centro_acopio y campana_mensual)
    $stmtCarrusel = $conexion->query('SELECT id, nombre, direccion, horario, tipo, distrito FROM puntos_acopio WHERE activo = 1 ORDER BY tipo DESC, RAND() LIMIT 4');
    $centrosCarrusel = $stmtCarrusel->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $totalPuntos = 3;
    $totalMateriales = 5;
    $centrosCarrusel = [];
}

require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Estilo rápido para controlar la opacidad de los indicadores activos del carrusel -->
<style>
    .carousel-indicators button {
        opacity: 0.3;
        transition: opacity 0.3s ease;
    }
    .carousel-indicators button.active {
        opacity: 1 !important;
    }
</style>

<!-- 1. Hero Section con profundidad y tarjetas flotantes -->
<section class="hero-inicio py-5 border-bottom">    
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 bg-success bg-opacity-10 text-success fw-semibold px-3 py-1 rounded-pill small mb-3 border border-success border-opacity-25">
                    <i class="bi bi-geo-alt-fill"></i> Cartago Sostenible
                </div>
                
                <h1 class="fw-bold mb-3 tracking-tight" style="font-size: clamp(2rem, 3.5vw, 2.75rem); line-height: 1.2; color: var(--bs-body-color, #212529) !important;">
    Hacia un Cartago más limpio con <span class="text-success">gestión inteligente</span> de residuos
</h1>

<p class="fs-6 mb-4 pe-lg-4" style="line-height: 1.6; color: var(--bs-secondary-color, #6c757d) !important;">
    Ubica centros de acopio autorizados, consulta calendarios de campañas móviles y aprende la clasificación adecuada de materiales para proteger nuestro cantón.
</p>

                <!-- Barra de acción rápida -->
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <a href="/puntos-acopio.php" class="btn btn-success px-4 py-2 rounded-pill fw-semibold shadow-sm">
                        <i class="bi bi-map-fill me-1"></i> Explorar Directorio
                    </a>
                    <a href="#como-clasificar" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold bg-white shadow-sm">
                        <i class="bi bi-info-circle me-1"></i> Guía Rápida
                    </a>
                </div>

                <!-- Mini métricas de impacto -->
                <div class="row g-3 pt-3 border-top">
                    <div class="col-auto">
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-success fs-3 fw-bold"><?= $totalPuntos ?></div>
                            <div class="small text-muted lh-sm">Puntos<br>habilitados</div>
                        </div>
                    </div>
                    <div class="col-auto px-3 border-start">
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-primary fs-3 fw-bold"><?= $totalMateriales ?>+</div>
                            <div class="small text-muted lh-sm">Tipos de<br>materiales</div>
                        </div>
                    </div>
                    <div class="col-auto px-3 border-start">
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-warning-emphasis fs-3 fw-bold">100%</div>
                            <div class="small text-muted lh-sm">Iniciativa<br>municipal</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ilustración con marco moderno -->
            <div class="col-lg-6">
                <div class="posicion-relativa">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-2 bg-white">
                        <img
                            src="/public/img/cartago-costa-rica.jpg"
                            alt="Contenedores de reciclaje clasificados"
                            class="img-fluid rounded-3"
                            fetchpriority="high"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Servicios de la Plataforma (Fondo blanco para contraste) -->
<section class="container-fluid py-5 bg-white border-bottom">
    <div class="container py-lg-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-success fw-bold text-uppercase small tracking-wide">Servicios a la Comunidad</span>
            <h2 class="h3 fw-bold text-dark mt-1">Infraestructura y Apoyo Ecológico</h2>
            <p class="text-muted small">Módulos diseñados para conectar al ciudadano con los servicios ambientales locales.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-4 bg-light tarjeta-hover">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3 mb-3 p-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-pin-map-fill fs-5"></i>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-2">Red de Centros de Acopio</h3>
                    <p class="text-muted small mb-3">
                        Información detallada de puntos fijos municipales, horarios de atención y rutas de acceso en los distritos de Cartago.
                    </p>
                    <a href="/puntos-acopio.php" class="text-success text-decoration-none fw-semibold small mt-auto">
                        Ver centros autorizados <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-4 bg-light tarjeta-hover">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 mb-3 p-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-calendar3-event-fill fs-5"></i>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-2">Campañas Periódicas</h3>
                    <p class="text-muted small mb-3">
                        Fechas y lugares programados para campañas mensuales comunitarias (Lourdes, Barrio El Molino y zonas aledañas).
                    </p>
                    <a href="/puntos-acopio.php" class="text-primary text-decoration-none fw-semibold small mt-auto">
                        Consultar fechas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-4 bg-light tarjeta-hover">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis rounded-3 mb-3 p-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-envelope-paper-heart-fill fs-5"></i>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-2">Canal de Sugerencias</h3>
                    <p class="text-muted small mb-3">
                        Espacio ciudadano para reportar puntos no registrados, dudas sobre residuos especiales y retroalimentación del servicio.
                    </p>
                    <a href="/contacto.php" class="text-warning-emphasis text-decoration-none fw-semibold small mt-auto">
                        Enviar reporte o consulta <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Carrusel Dinámico de Centros de Acopio Destacados -->
<?php if (!empty($centrosCarrusel)): ?>
<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <span class="text-success fw-bold text-uppercase small tracking-wide">Infraestructura Verificada</span>
            <h2 class="h3 fw-bold text-dark mt-1">Centros de Acopio Destacados en el Cantón</h2>
            <p class="text-muted small">Conoce algunos de los puntos clave disponibles para la recepción de tus residuos.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div id="carruselCentros" class="carousel slide shadow-sm rounded-4 overflow-hidden bg-white border" data-bs-ride="carousel">
                    
                    <!-- Elementos del carrusel -->
                    <div class="carousel-inner p-5">
                        <?php foreach ($centrosCarrusel as $index => $centro): ?>
                            <?php $esCampana = ($centro['tipo'] ?? '') === 'campana_mensual'; ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="min-height: 240px;">
                                <div class="row align-items-center h-100">
                                    <div class="col-md-8 mb-3 mb-md-0 pe-md-4">
                                        <div class="mb-2">
                                            <?php if ($esCampana): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-3 py-1 small">
                                                    <i class="bi bi-truck me-1"></i> Campaña Mensual
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 small">
                                                    <i class="bi bi-buildings me-1"></i> Centro Fijo
                                                </span>
                                            <?php endif; ?>
                                            <?php if (!empty($centro['distrito'])): ?>
                                                <span class="badge text-bg-light border text-muted small ms-1"><?= htmlspecialchars($centro['distrito']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="h4 fw-bold text-dark mb-2"><?= htmlspecialchars($centro['nombre']) ?></h3>
                                        <p class="text-secondary small mb-2">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($centro['direccion']) ?>
                                        </p>
                                        <p class="text-muted small mb-4">
                                            <i class="bi bi-clock text-success me-1"></i> <strong>Horario:</strong> <?= htmlspecialchars($centro['horario'] ?: 'Consultar centro') ?>
                                        </p>
                                        <div>
                                            <a href="/punto-acopio.php?id=<?= (int) $centro['id'] ?>" class="btn btn-success btn-sm px-4 rounded-pill fw-semibold">
                                                <i class="bi bi-eye me-1"></i> Ver Ficha Técnica Completa
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="p-4 bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center text-success" style="width: 100px; height: 100px;">
                                            <i class="bi bi-recycle fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Barra inferior con controles y puntos indicadores sincronizados -->
                    <div class="bg-light px-4 py-3 border-top d-flex align-items-center justify-content-between">
                        <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center gap-1" type="button" data-bs-target="#carruselCentros" data-bs-slide="prev">
                            <i class="bi bi-chevron-left"></i> Anterior
                        </button>

                        <div class="carousel-indicators position-static m-0 d-flex gap-2 align-items-center" style="text-indent: 0;">
                            <?php foreach ($centrosCarrusel as $index => $centro): ?>
                                <button type="button" data-bs-target="#carruselCentros" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $index + 1 ?>" style="width: 12px; height: 12px; border-radius: 50%; background-color: #198754; border: none;"></button>
                            <?php endforeach; ?>
                        </div>

                        <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center gap-1" type="button" data-bs-target="#carruselCentros" data-bs-slide="next">
                            Siguiente <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Guía interactiva de materiales -->
<section id="como-clasificar" class="py-5 bg-white border-bottom">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 mb-5">
            <div class="col-md-8">
                <span class="text-success fw-bold text-uppercase small tracking-wide">Clasificación Básica</span>
                <h2 class="h3 fw-bold text-dark mt-1">¿Cómo entregar tus residuos limpios?</h2>
                <p class="text-muted small mb-0">Cada material debe cumplir condiciones mínimas para ser recibido y revalorizado adecuadamente.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/puntos-acopio.php" class="btn btn-outline-success btn-sm rounded-pill px-3">
                    Ver qué recibe cada punto
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-box2 text-warning fs-4"></i>
                        <h4 class="h6 fw-bold text-dark mb-0">Papel y Cartón</h4>
                    </div>
                    <p class="small text-muted mb-0">Entregar secos, aplanados y amarrados. Evitar cartón con restos de grasa o alimentos.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-cup-straw text-primary fs-4"></i>
                        <h4 class="h6 fw-bold text-dark mb-0">Plásticos (#1, #2)</h4>
                    </div>
                    <p class="small text-muted mb-0">Enjuagar botellas, aplastarlas para ahorrar espacio y separar las tapas plásticas.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-slash-circle text-success fs-4"></i>
                        <h4 class="h6 fw-bold text-dark mb-0">Vidrio</h4>
                    </div>
                    <p class="small text-muted mb-0">Botellas y frascos limpios sin tapas. No mezclar con espejos, bombillos ni cerámica.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-hammer text-secondary fs-4"></i>
                        <h4 class="h6 fw-bold text-dark mb-0">Aluminio y Hojalata</h4>
                    </div>
                    <p class="small text-muted mb-0">Latas de refresco y conservas limpias, escurridas y ligeramente aplastadas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Artículos Destacados del Blog -->
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-star-fill me-1"></i> Destacados
                </span>
                <h2 class="fw-bold text-dark mb-1">Aprende a reciclar mejor</h2>
                <p class="text-secondary mb-0">Explora nuestras guías rápidas y consejos ambientales para aplicar en el hogar.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="/blog.php" class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                    Ver todo el Blog <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Destacado 1 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-light">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="public/img/blog-1.jpg" alt="Separación en casa" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1 text-success"></i> 15 de Octubre, 2026</div>
                        <h5 class="card-title fw-bold text-dark fs-6 mb-2">Guía definitiva: ¿Cómo separar los residuos en casa sin morir en el intento?</h5>
                        <p class="card-text text-secondary small flex-grow-1 mb-3">Aprende los errores más comunes al reciclar y cómo organizar tus recipientes en la cocina.</p>
                        <a href="/articulo.php?id=1" class="btn btn-success rounded-pill btn-sm fw-semibold w-100">
                            Leer guía <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Destacado 2 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-light">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="public/img/blog-2.jpg" alt="Aceite de cocina" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1 text-success"></i> 22 de Octubre, 2026</div>
                        <h5 class="card-title fw-bold text-dark fs-6 mb-2">El peligro silencioso: ¿Qué pasa cuando tiras aceite por el fregadero?</h5>
                        <p class="card-text text-secondary small flex-grow-1 mb-3">Un solo litro de aceite puede contaminar miles de litros de agua. Conoce el impacto ambiental.</p>
                        <a href="/articulo.php?id=2" class="btn btn-success rounded-pill btn-sm fw-semibold w-100">
                            Leer guía <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Destacado 3 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-light">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="public/img/blog-3.jpg" alt="Residuos Electrónicos" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1 text-success"></i> 02 de Noviembre, 2026</div>
                        <h5 class="card-title fw-bold text-dark fs-6 mb-2">Residuos Electrónicos (E-Waste): ¿Dónde deben entregarse en Cartago?</h5>
                        <p class="card-text text-secondary small flex-grow-1 mb-3">Celulares viejos, cables y computadoras no deben ir a la basura ordinaria.</p>
                        <a href="/articulo.php?id=3" class="btn btn-success rounded-pill btn-sm fw-semibold w-100">
                            Leer guía <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Pasos para participar (Timeline estilizado) -->
<section class="container py-5">
    <div class="text-center max-w-700 mx-auto mb-5">
        <span class="text-success fw-bold text-uppercase small tracking-wide">Ruta Ciudadana</span>
        <h2 class="h3 fw-bold text-dark mt-1">Tu proceso en tres pasos sencillos</h2>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 bg-white p-4 rounded-3 shadow-sm text-center h-100 position-relative">
                <div class="bg-success text-white rounded-pill fw-bold px-3 py-1 small d-inline-block mx-auto mb-3">
                    Paso 01
                </div>
                <h3 class="h5 fw-bold text-dark mb-2">Clasifica en Casa</h3>
                <p class="text-muted small mb-0">
                    Mantén recipientes separados en tu hogar y verifica que los materiales no contengan grasa ni líquidos.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 bg-white p-4 rounded-3 shadow-sm text-center h-100 position-relative">
                <div class="bg-success text-white rounded-pill fw-bold px-3 py-1 small d-inline-block mx-auto mb-3">
                    Paso 02
                </div>
                <h3 class="h5 fw-bold text-dark mb-2">Elige tu Punto</h3>
                <p class="text-muted small mb-0">
                    Consulta el directorio para verificar si tu punto más cercano atiende entre semana o en sábados de campaña.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 bg-white p-4 rounded-3 shadow-sm text-center h-100 position-relative">
                <div class="bg-success text-white rounded-pill fw-bold px-3 py-1 small d-inline-block mx-auto mb-3">
                    Paso 03
                </div>
                <h3 class="h5 fw-bold text-dark mb-2">Entrega Responsable</h3>
                <p class="text-muted small mb-0">
                    Acude al centro en el horario estipulado. Al entregar tus residuos apoyas la economía circular de Cartago.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Banner CTA final de acción comunitaria -->
<section class="container pb-5">
    <div class="p-4 p-md-5 rounded-4 bg-success text-white position-relative overflow-hidden shadow-sm">
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <h2 class="fw-bold mb-2 text-white">¿Tienes materiales listos para entregar?</h2>
                <p class="text-white-50 mb-0">Encuentra de inmediato el centro de acopio o campaña más cercana a tu comunidad.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/puntos-acopio.php" class="btn btn-light text-success fw-bold px-4 py-2 rounded-pill shadow-sm">
                    Ir al Catálogo de Centros
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>