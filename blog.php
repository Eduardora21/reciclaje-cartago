<?php
$tituloPagina = 'Blog Verde | Reciclaje Cartago';
require_once __DIR__ . '/views/layouts/header.php';
?>

<div class="container py-5">
    <!-- Encabezado de la sección -->
    <div class="row mb-5 text-center">
        <div class="col-lg-8 mx-auto">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold mb-3">
                <i class="bi bi-journal-richtext me-1"></i> Educación Ambiental
            </span>
            <h1 class="fw-bold text-dark display-5 mb-3">Blog y Guías Verdes</h1>
            <p class="text-secondary lead">
                Artículos, consejos prácticos e información de valor para mejorar la gestión de residuos en los hogares y comunidades de Cartago.
            </p>
        </div>
    </div>

    <!-- Lista de los 9 Artículos -->
    <div class="row g-4">
        <!-- Artículo 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-1.jpg" alt="Separación en casa" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 15 de Octubre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Guía definitiva: ¿Cómo separar los residuos en casa sin morir en el intento?</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Aprende los errores más comunes al reciclar y cómo organizar tus recipientes en la cocina para optimizar el proceso.
                    </p>
                    <a href="/articulo.php?id=1" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 2 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-2.jpg" alt="Aceite de cocina" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 22 de Octubre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">El peligro silencioso: ¿Qué pasa cuando tiras aceite por el fregadero?</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Un solo litro de aceite puede contaminar miles de litros de agua. Conoce el impacto ambiental en los mantos acuíferos.
                    </p>
                    <a href="/articulo.php?id=2" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-3.jpg" alt="Residuos electrónicos" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 02 de Noviembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Residuos Electrónicos (E-Waste): ¿Dónde deben entregarse en Cartago?</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Celulares viejos, cables y computadoras dañadas no deben ir a la basura ordinaria. Descubre las campañas de rezago.
                    </p>
                    <a href="/articulo.php?id=3" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-4.jpg" alt="Compostaje" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 10 de Noviembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Compostaje casero: Transforma tus residuos orgánicos en abono fértil</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Más del 50% de la basura de nuestros hogares es orgánica. Aprende a crear tu propia compostera paso a paso.
                    </p>
                    <a href="/articulo.php?id=4" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 5 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-5.jpg" alt="Plásticos" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 18 de Noviembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Mitos y realidades sobre los plásticos de un solo uso en Costa Rica</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        ¿Cuáles plásticos se reciclan realmente y cuáles terminan en vertederos? Descifra los códigos numéricos de los envases.
                    </p>
                    <a href="/articulo.php?id=5" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 6 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-6.jpg" alt="Pilas y baterías" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 25 de Noviembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">El impacto de las pilas y baterías: ¿Por qué nunca van al basurero común?</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Metales pesados como el cadmio y el mercurio representan un riesgo severo. Conoce los puntos de recolección especializados.
                    </p>
                    <a href="/articulo.php?id=6" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 7 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-7.jpg" alt="Moda sostenible" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 03 de Diciembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Moda circular y consumo responsable: Dale una segunda vida a tu ropa</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        La industria textil es de las más contaminantes del mundo. Alternativas locales para donar, reciclar o reutilizar prendas.
                    </p>
                    <a href="/articulo.php?id=7" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 8 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-8.jpg" alt="Economía circular" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 12 de Diciembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">Economía circular en Cartago: Iniciativas locales que están marcando pauta</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Cómo las pequeñas empresas y emprendimientos de la vieja metrópoli están transformando residuos en nuevos productos.
                    </p>
                    <a href="/articulo.php?id=8" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Artículo 9 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <img src="public/img/blog-9.jpg" alt="Campañas comunitarias" class="card-img-top object-fit-cover" style="height: 200px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> 20 de Diciembre, 2026</div>
                    <h5 class="card-title fw-bold text-dark">El poder del voluntariado: Campañas de limpieza en barrios y ríos de Cartago</h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        Historias de vecinos organizados que recuperaron espacios públicos y quebradas gracias al trabajo comunal unificado.
                    </p>
                    <a href="/articulo.php?id=9" class="btn btn-outline-success rounded-pill btn-sm mt-3 fw-semibold align-self-start">
                        Leer artículo <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>