<?php
$tituloPagina = 'Blog Verde | Reciclaje Cartago';

$articulosBlog = [
    [
        'id' => 1,
        'fecha' => '15 de Octubre, 2026',
        'lectura' => '4 min',
        'categoria' => 'hogar',
        'categoria_nombre' => 'Hogar y Separación',
        'imagen' => 'public/img/blog-1.jpg',
        'alt' => 'Separación en casa',
        'titulo' => 'Guía definitiva: ¿Cómo separar los residuos en casa sin morir en el intento?',
        'resumen' => 'Aprende los errores más comunes al reciclar y cómo organizar tus recipientes en la cocina para optimizar el proceso.',
        'destacado' => true,
        'top' => 1
    ],
    [
        'id' => 2,
        'fecha' => '22 de Octubre, 2026',
        'lectura' => '3 min',
        'categoria' => 'hogar',
        'categoria_nombre' => 'Hogar y Separación',
        'imagen' => 'public/img/blog-2.jpg',
        'alt' => 'Aceite de cocina',
        'titulo' => 'El peligro silencioso: ¿Qué pasa cuando tiras aceite por el fregadero?',
        'resumen' => 'Un solo litro de aceite puede contaminar miles de litros de agua. Conoce el impacto ambiental en los mantos acuíferos.',
        'destacado' => false,
        'top' => 2
    ],
    [
        'id' => 3,
        'fecha' => '02 de Noviembre, 2026',
        'lectura' => '5 min',
        'categoria' => 'especiales',
        'categoria_nombre' => 'Residuos Especiales',
        'imagen' => 'public/img/blog-3.jpg',
        'alt' => 'Residuos electrónicos',
        'titulo' => 'Residuos Electrónicos (E-Waste): ¿Dónde deben entregarse en Cartago?',
        'resumen' => 'Celulares viejos, cables y computadoras dañadas no deben ir a la basura ordinaria. Descubre las campañas de rezago.',
        'destacado' => false,
        'top' => 3
    ],
    [
        'id' => 4,
        'fecha' => '10 de Noviembre, 2026',
        'lectura' => '6 min',
        'categoria' => 'hogar',
        'categoria_nombre' => 'Hogar y Separación',
        'imagen' => 'public/img/blog-4.jpg',
        'alt' => 'Compostaje',
        'titulo' => 'Compostaje casero: Transforma tus residuos orgánicos en abono fértil',
        'resumen' => 'Más del 50% de la basura de nuestros hogares es orgánica. Aprende a crear tu propia compostera paso a paso.',
        'destacado' => false,
        'top' => 0
    ],
    [
        'id' => 5,
        'fecha' => '18 de Noviembre, 2026',
        'lectura' => '4 min',
        'categoria' => 'hogar',
        'categoria_nombre' => 'Hogar y Separación',
        'imagen' => 'public/img/blog-5.jpg',
        'alt' => 'Plásticos',
        'titulo' => 'Mitos y realidades sobre los plásticos de un solo uso en Costa Rica',
        'resumen' => '¿Cuáles plásticos se reciclan realmente y cuáles terminan en vertederos? Descifra los códigos numéricos de los envases.',
        'destacado' => false,
        'top' => 4
    ],
    [
        'id' => 6,
        'fecha' => '25 de Noviembre, 2026',
        'lectura' => '4 min',
        'categoria' => 'especiales',
        'categoria_nombre' => 'Residuos Especiales',
        'imagen' => 'public/img/blog-6.jpg',
        'alt' => 'Pilas y baterías',
        'titulo' => 'El impacto de las pilas y baterías: ¿Por qué nunca van al basurero común?',
        'resumen' => 'Metales pesados como el cadmio y el mercurio representan un riesgo severo. Conoce los puntos de recolección especializados.',
        'destacado' => false,
        'top' => 0
    ],
    [
        'id' => 7,
        'fecha' => '03 de Diciembre, 2026',
        'lectura' => '5 min',
        'categoria' => 'comunidad',
        'categoria_nombre' => 'Comunidad y Circularidad',
        'imagen' => 'public/img/blog-7.jpg',
        'alt' => 'Moda sostenible',
        'titulo' => 'Moda circular y consumo responsable: Dale una segunda vida a tu ropa',
        'resumen' => 'La industria textil es de las más contaminantes del mundo. Alternativas locales para donar, reciclar o reutilizar prendas.',
        'destacado' => false,
        'top' => 0
    ],
    [
        'id' => 8,
        'fecha' => '12 de Diciembre, 2026',
        'lectura' => '5 min',
        'categoria' => 'comunidad',
        'categoria_nombre' => 'Comunidad y Circularidad',
        'imagen' => 'public/img/blog-8.jpg',
        'alt' => 'Economía circular',
        'titulo' => 'Economía circular en Cartago: Iniciativas locales que están marcando pauta',
        'resumen' => 'Cómo las pequeñas empresas y emprendimientos de la vieja metrópoli están transformando residuos en nuevos productos.',
        'destacado' => false,
        'top' => 0
    ],
    [
        'id' => 9,
        'fecha' => '20 de Diciembre, 2026',
        'lectura' => '4 min',
        'categoria' => 'comunidad',
        'categoria_nombre' => 'Comunidad y Circularidad',
        'imagen' => 'public/img/blog-9.jpg',
        'alt' => 'Campañas comunitarias',
        'titulo' => 'El poder del voluntariado: Campañas de limpieza en barrios y ríos de Cartago',
        'resumen' => 'Historias de vecinos organizados que recuperaron espacios públicos y quebradas gracias al trabajo comunal unificado.',
        'destacado' => false,
        'top' => 0
    ]
];

$topArticulos = array_filter($articulosBlog, static function ($a) {
    return ($a['top'] ?? 0) > 0;
});
usort($topArticulos, static function ($a, $b) {
    return $a['top'] <=> $b['top'];
});

require_once __DIR__ . '/views/layouts/header.php';
?>

<style>
    .encabezado-blog-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(21, 115, 71, 0.15), transparent 45%),
            linear-gradient(180deg, #e8f5ee 0%, #f6f7f5 100%);
        border-bottom: 1px solid var(--rc-borde);
    }
    [data-bs-theme="dark"] .encabezado-blog-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(47, 179, 115, 0.16), transparent 45%),
            linear-gradient(180deg, #17221c 0%, #121619 100%);
        border-bottom-color: #2b3035;
    }
    .tarjeta-blog-rc {
        border-top: 4px solid var(--bs-primary) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .tarjeta-blog-rc:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 22px -10px rgba(13, 74, 46, 0.18) !important;
    }
    .panel-sidebar-verde {
        background-color: #ffffff;
        border: 1px solid var(--rc-borde);
        border-top: 4px solid var(--bs-primary);
    }
    [data-bs-theme="dark"] .panel-sidebar-verde {
        background-color: #1e242b;
        border-color: #2b3035;
        border-top-color: #2fb373;
    }
    .item-top-blog {
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .item-top-blog:hover {
        background-color: var(--rc-verde-suave);
        transform: translateX(2px);
    }
    [data-bs-theme="dark"] .item-top-blog:hover {
        background-color: rgba(47, 179, 115, 0.1);
    }
    .numero-top-rc {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--bs-primary);
        min-width: 28px;
    }
    .tarjeta-cta-blog-verde {
        background-color: #157347;
        background-image: linear-gradient(135deg, #0d4a2e 0%, #157347 100%);
        color: #ffffff;
    }
</style>

<!-- Encabezado institucional con presencia verde -->
<div class="encabezado-blog-rc py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success fw-medium">Inicio</a></li>
                <li class="breadcrumb-item active text-secondary" aria-current="page">Blog Verde</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="badge bg-white text-success border border-success border-opacity-25 px-3 py-1 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-journal-richtext me-1"></i> Educación Ambiental
                </span>
                <h1 class="h2 fw-bold mb-1">Blog y Guías Verdes</h1>
                <p class="text-secondary small mb-0">
                    Artículos, consejos prácticos e información de valor para mejorar la gestión de residuos en los hogares y comunidades de Cartago.
                </p>
            </div>

            <div class="px-3 py-2 rounded-pill bg-success text-white fw-semibold small shadow-sm">
                <i class="bi bi-book-half me-1"></i> <?= count($articulosBlog) ?> guías publicadas
            </div>
        </div>
    </div>
</div>

<section class="container pb-5">
    <!-- Barra de búsqueda y filtro rápido por tema -->
    <div class="card border rounded-4 shadow-sm p-3 p-md-4 bg-white mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-light text-success border-end-0"><i class="bi bi-search"></i></span>
                    <input
                        type="search"
                        id="buscadorBlog"
                        class="form-control border-start-0"
                        placeholder="Buscar guía por tema, material o palabra..."
                    >
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 justify-content-lg-end" id="filtrosBlog">
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold filtro-cat-blog" data-cat="todos">
                        Todos (<?= count($articulosBlog) ?>)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold filtro-cat-blog" data-cat="hogar">
                        Hogar y Separación
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold filtro-cat-blog" data-cat="especiales">
                        Residuos Especiales
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold filtro-cat-blog" data-cat="comunidad">
                        Comunidad y Circularidad
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Columna Principal (Izquierda): Artículo Destacado + Cuadrícula -->
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-success small fw-bold text-uppercase tracking-wide" id="tituloListadoBlog">
                    Todas las publicaciones
                </span>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1" id="contadorArticulosBlog">
                    <?= count($articulosBlog) ?> mostrados
                </span>
            </div>

            <!-- Artículo Principal Destacado -->
            <?php $principal = $articulosBlog[0]; ?>
            <article
                class="card border shadow-sm rounded-4 bg-white overflow-hidden tarjeta-blog-rc mb-4 item-articulo-blog"
                data-categoria="<?= htmlspecialchars($principal['categoria']) ?>"
                data-texto="<?= htmlspecialchars(mb_strtolower($principal['titulo'] . ' ' . $principal['resumen'] . ' ' . $principal['categoria_nombre'])) ?>"
            >
                <div class="row g-0 align-items-stretch">
                    <div class="col-md-5">
                        <img
                            src="<?= htmlspecialchars($principal['imagen']) ?>"
                            alt="<?= htmlspecialchars($principal['alt']) ?>"
                            class="w-100 h-100 object-fit-cover"
                            style="min-height: 220px;"
                        >
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4 d-flex flex-column h-100">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 small">
                                <span class="badge bg-success text-white rounded-pill px-3 py-1">
                                    <i class="bi bi-star-fill me-1"></i> Guía recomendada
                                </span>
                                <span class="text-success fw-semibold"><?= htmlspecialchars($principal['categoria_nombre']) ?></span>
                            </div>

                            <h2 class="h5 fw-bold mb-2">
                                <a href="/articulo.php?id=<?= (int) $principal['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($principal['titulo']) ?>
                                </a>
                            </h2>

                            <p class="small text-secondary flex-grow-1 mb-3">
                                <?= htmlspecialchars($principal['resumen']) ?>
                            </p>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top small text-secondary">
                                <span>
                                    <i class="bi bi-calendar3 text-success me-1"></i><?= htmlspecialchars($principal['fecha']) ?>
                                    · <i class="bi bi-clock ms-1 me-1"></i><?= htmlspecialchars($principal['lectura']) ?>
                                </span>
                                <a href="/articulo.php?id=<?= (int) $principal['id'] ?>" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                                    Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Cuadrícula del resto de artículos -->
            <div class="row g-4" id="gridArticulosBlog">
                <?php foreach (array_slice($articulosBlog, 1) as $art): ?>
                    <div
                        class="col-md-6 item-articulo-blog"
                        data-categoria="<?= htmlspecialchars($art['categoria']) ?>"
                        data-texto="<?= htmlspecialchars(mb_strtolower($art['titulo'] . ' ' . $art['resumen'] . ' ' . $art['categoria_nombre'])) ?>"
                    >
                        <article class="card border shadow-sm rounded-4 h-100 overflow-hidden bg-white tarjeta-blog-rc">
                            <div style="height: 185px; overflow: hidden;">
                                <img
                                    src="<?= htmlspecialchars($art['imagen']) ?>"
                                    alt="<?= htmlspecialchars($art['alt']) ?>"
                                    class="w-100 h-100 object-fit-cover"
                                >
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between gap-2 small mb-2">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">
                                        <?= htmlspecialchars($art['categoria_nombre']) ?>
                                    </span>
                                    <span class="text-secondary">
                                        <i class="bi bi-clock me-1"></i><?= htmlspecialchars($art['lectura']) ?>
                                    </span>
                                </div>

                                <div class="text-secondary small mb-1">
                                    <i class="bi bi-calendar3 text-success me-1"></i><?= htmlspecialchars($art['fecha']) ?>
                                </div>

                                <h3 class="h6 fw-bold mb-2">
                                    <a href="/articulo.php?id=<?= (int) $art['id'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($art['titulo']) ?>
                                    </a>
                                </h3>

                                <p class="small text-secondary flex-grow-1 mb-3">
                                    <?= htmlspecialchars($art['resumen']) ?>
                                </p>

                                <a href="/articulo.php?id=<?= (int) $art['id'] ?>" class="btn btn-outline-success rounded-pill btn-sm w-100 fw-semibold mt-auto">
                                    Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Mensaje cuando el filtro o búsqueda no encuentra coincidencias -->
            <div id="sinResultadosBlog" class="card border rounded-4 bg-white p-5 text-center shadow-sm mt-3" hidden>
                <i class="bi bi-journal-x fs-1 text-success opacity-50 mb-2"></i>
                <h3 class="h6 fw-bold mb-1">No hay artículos con ese criterio</h3>
                <p class="small text-secondary mb-3">Prueba con otra palabra clave o vuelve a mostrar todas las categorías.</p>
                <div>
                    <button type="button" id="btnResetBlog" class="btn btn-success btn-sm rounded-pill px-4 fw-semibold">
                        Ver todos los artículos
                    </button>
                </div>
            </div>
        </div>

        <!-- Columna Lateral Derecha: Top Lecturas + Temas + Acceso Directorio -->
        <aside class="col-lg-4">
            <!-- Top Lecturas en chiquito -->
            <div class="rounded-4 p-4 shadow-sm panel-sidebar-verde mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-fire text-success me-1"></i> Top lecturas en Cartago
                    </h2>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill small">Más leídas</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <?php foreach ($topArticulos as $idx => $top): ?>
                        <a
                            href="/articulo.php?id=<?= (int) $top['id'] ?>"
                            class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none border item-top-blog"
                        >
                            <span class="numero-top-rc text-center">0<?= $idx + 1 ?></span>
                            <img
                                src="<?= htmlspecialchars($top['imagen']) ?>"
                                alt="<?= htmlspecialchars($top['alt']) ?>"
                                width="54"
                                height="54"
                                class="rounded-3 object-fit-cover flex-shrink-0"
                            >
                            <div class="min-w-0">
                                <span class="d-block text-success fw-semibold" style="font-size: 0.72rem;">
                                    <?= htmlspecialchars($top['categoria_nombre']) ?>
                                </span>
                                <h3 class="small fw-bold text-dark mb-0" style="line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($top['titulo']) ?>
                                </h3>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Explorar por tema -->
            <div class="rounded-4 p-4 shadow-sm panel-sidebar-verde mb-4">
                <h2 class="h6 fw-bold mb-2">
                    <i class="bi bi-tags-fill text-success me-1"></i> Explorar por tema
                </h2>
                <p class="small text-secondary mb-3">Filtra rápidamente según el tipo de residuo o iniciativa.</p>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 tag-rapido-blog" data-cat="hogar">
                        # Separación en casa
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 tag-rapido-blog" data-cat="hogar">
                        # Compostaje y plásticos
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 tag-rapido-blog" data-cat="especiales">
                        # Electrónicos y pilas
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 tag-rapido-blog" data-cat="comunidad">
                        # Economía circular
                    </button>
                </div>
            </div>

            <!-- Bloque de acción hacia el directorio -->
            <div class="rounded-4 p-4 shadow-sm tarjeta-cta-blog-verde">
                <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 small mb-2">
                    De la guía a la acción
                </span>
                <h2 class="h5 fw-bold text-white mb-2">¿Ya tienes tus residuos separados?</h2>
                <p class="small text-white-50 mb-3">
                    Consulta los 15 centros fijos y campañas mensuales habilitados en el cantón de Cartago.
                </p>
                <a href="/puntos-acopio.php" class="btn btn-light text-success btn-sm rounded-pill px-4 py-2 fw-bold w-100 shadow-sm">
                    <i class="bi bi-geo-alt-fill me-1"></i> Ubicar punto de acopio
                </a>
            </div>
        </aside>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscadorBlog');
    const botonesCat = document.querySelectorAll('.filtro-cat-blog');
    const tagsRapidos = document.querySelectorAll('.tag-rapido-blog');
    const items = document.querySelectorAll('.item-articulo-blog');
    const contador = document.getElementById('contadorArticulosBlog');
    const tituloListado = document.getElementById('tituloListadoBlog');
    const sinResultados = document.getElementById('sinResultadosBlog');
    const btnReset = document.getElementById('btnResetBlog');

    let categoriaActiva = 'todos';

    const nombresCategorias = {
        todos: 'Todas las publicaciones',
        hogar: 'Hogar y Separación',
        especiales: 'Residuos Especiales',
        comunidad: 'Comunidad y Circularidad'
    };

    function aplicarFiltros() {
        const termino = (buscador ? buscador.value : '').trim().toLowerCase();
        let visibles = 0;

        items.forEach(function (item) {
            const cat = item.getAttribute('data-categoria') || '';
            const texto = item.getAttribute('data-texto') || '';
            const coincideCat = categoriaActiva === 'todos' || cat === categoriaActiva;
            const coincideTexto = termino === '' || texto.includes(termino);

            if (coincideCat && coincideTexto) {
                item.hidden = false;
                visibles++;
            } else {
                item.hidden = true;
            }
        });

        if (contador) {
            contador.textContent = visibles + (visibles === 1 ? ' mostrado' : ' mostrados');
        }
        if (tituloListado) {
            tituloListado.textContent = nombresCategorias[categoriaActiva] || 'Publicaciones';
        }
        if (sinResultados) {
            sinResultados.hidden = visibles > 0;
        }
    }

    function seleccionarCategoria(cat) {
        categoriaActiva = cat;
        botonesCat.forEach(function (btn) {
            const esActiva = btn.getAttribute('data-cat') === cat;
            btn.classList.toggle('btn-success', esActiva);
            btn.classList.toggle('btn-outline-success', !esActiva);
        });
        aplicarFiltros();
    }

    botonesCat.forEach(function (btn) {
        btn.addEventListener('click', function () {
            seleccionarCategoria(btn.getAttribute('data-cat'));
        });
    });

    tagsRapidos.forEach(function (tag) {
        tag.addEventListener('click', function () {
            seleccionarCategoria(tag.getAttribute('data-cat'));
            if (buscador) {
                buscador.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    if (buscador) {
        buscador.addEventListener('input', aplicarFiltros);
    }

    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (buscador) buscador.value = '';
            seleccionarCategoria('todos');
        });
    }
});
</script>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>