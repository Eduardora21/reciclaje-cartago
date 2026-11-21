<?php
$valorId = $_GET['id'] ?? '1';
$idArticulo = filter_var($valorId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 9]]) ?: 1;

$articulos = [
    1 => [
        'titulo' => 'Guía definitiva: ¿Cómo separar los residuos en casa sin morir en el intento?',
        'fecha' => '15 de Octubre, 2026',
        'lectura' => '4 min de lectura',
        'categoria' => 'Educación Hogar',
        'imagen' => 'public/img/blog-1.jpg',
        'claves' => [
            'Usa al menos dos recipientes visibles: uno para valorizables limpios y otro para ordinarios.',
            'Enjuaga y seca botellas, latas y envases antes de guardarlos para evitar malos olores.',
            'Aplana las cajas de cartón para ahorrar espacio hasta el día de entrega.'
        ],
        'contenido' => 'Separar los residuos en el hogar puede parecer una tarea abrumadora al principio, pero con un sistema adecuado se vuelve un hábito automático. Lo primero es contar con dos recipientes principales diferenciados: valorizables (plásticos, cartón, latas) y ordinarios.<br><br><strong>Regla de oro:</strong> Todo envase que vaya al centro de acopio debe estar seco y libre de restos orgánicos. Enjuagar rápidamente un envase de leche o limpiar una lata evita malos olores en casa y asegura que el material no se contamine para su posterior reciclaje en Cartago.<br><br>Si vives en un espacio pequeño, una caja resistente o bolsa reutilizable dedicada exclusivamente a papel, cartón y plásticos limpios es suficiente para empezar esta misma semana.'
    ],
    2 => [
        'titulo' => 'El peligro silencioso: ¿Qué pasa cuando tiras aceite por el fregadero?',
        'fecha' => '22 de Octubre, 2026',
        'lectura' => '3 min de lectura',
        'categoria' => 'Impacto Ambiental',
        'imagen' => 'public/img/blog-2.jpg',
        'claves' => [
            'Nunca viertas aceite caliente ni frío en el fregadero o el inodoro.',
            'Guárdalo frío en una botella plástica bien cerrada con ayuda de un embudo.',
            'Entrégalo en puntos autorizados o campañas municipales de Cartago.'
        ],
        'contenido' => 'El aceite vegetal que utilizamos para cocinar es uno de los contaminantes domésticos más agresivos. Al verterlo por el caño, este se adhiere a las tuberías provocando obstrucciones y, al llegar a los cuerpos de agua, crea una película impermeable que impide el oxígeno para la vida acuática.<br><br><strong>La solución:</strong> Deja enfriar el aceite, colócalo con la ayuda de un embudo en una botella plástica con tapa y, cuando esté llena, llévala a los puntos de acopio municipales autorizados.<br><br>Además de evitar atascos costosos en las cañerías de tu vivienda, ese aceite recolectado puede aprovecharse para producir biodiésel o jabones industriales.'
    ],
    3 => [
        'titulo' => 'Residuos Electrónicos (E-Waste): ¿Dónde deben entregarse en Cartago?',
        'fecha' => '02 de Noviembre, 2026',
        'lectura' => '5 min de lectura',
        'categoria' => 'Tecnología y Residuos',
        'imagen' => 'public/img/blog-3.jpg',
        'claves' => [
            'No desarmes pantallas ni baterías infladas en casa por seguridad.',
            'Borra tus datos personales de teléfonos o computadoras antes de entregarlos.',
            'Consulta en el directorio los centros y campañas que reciben RAEE en Cartago.'
        ],
        'contenido' => 'Los aparatos eléctricos y electrónicos obsoletos contienen componentes peligrosos como plomo, mercurio y cadmio, los cuales no deben mezclarse con la basura común bajo ninguna circunstancia.<br><br>En el cantón de Cartago se habilitan periódicamente campañas especiales de recolección de rezago electrónico en coordinación con los comités locales y planteles municipales. Mantente atento a nuestro directorio para conocer las fechas de estas campañas.<br><br>Cables, cargadores, teclados, ratones, celulares dañados y pequeños electrodomésticos pueden entregarse por separado para que sus metales y circuitos sean recuperados de forma segura.'
    ],
    4 => [
        'titulo' => 'Compostaje casero: Transforma tus residuos orgánicos en abono fértil',
        'fecha' => '10 de Noviembre, 2026',
        'lectura' => '6 min de lectura',
        'categoria' => 'Educación Hogar',
        'imagen' => 'public/img/blog-4.jpg',
        'claves' => [
            'Alterna capas de restos húmedos (cáscaras de frutas/verduras) con material seco (hojas o cartón sin tinta).',
            'Evita agregar carnes, lácteos, aceites o heces de mascotas a la compostera doméstica.',
            'Remueve la mezcla una vez por semana para mantenerla aireada y sin olores.'
        ],
        'contenido' => 'El compostaje es el proceso natural de descomposición de la materia orgánica mediante el cual bacterias y hongos transforman restos de frutas, verduras y hojas secas en un nutriente excepcional para las plantas.<br><br>Para iniciar en casa, mantén una proporción equilibrada entre materiales húmedos (restos de cocina verdes) y materiales secos (cartón triturado o ramas secas) para evitar malos olores y acelerar el proceso.<br><br>Compostar en casa reduce casi a la mitad el peso de las bolsas de basura que sacas cada semana y mejora la tierra de jardines y macetas.'
    ],
    5 => [
        'titulo' => 'Mitos y realidades sobre los plásticos de un solo uso en Costa Rica',
        'fecha' => '18 de Noviembre, 2026',
        'lectura' => '4 min de lectura',
        'categoria' => 'Impacto Ambiental',
        'imagen' => 'public/img/blog-5.jpg',
        'claves' => [
            'Prioriza separar botellas PET (#1) y envases rígidos PEAD (#2), que tienen mayor demanda de reciclaje.',
            'Revisa el triángulo numerado en la base del envase antes de clasificarlo.',
            'Aplasta las botellas sin tapa o con la tapa limpia según indique cada centro.'
        ],
        'contenido' => 'No todos los plásticos se procesan de la misma manera. En Costa Rica, la legislación y la capacidad de las plantas recicladoras se enfocan principalmente en los polímeros termoplásticos identificados con los números 1 (PET) y 2 (PEHD).<br><br>Conocer qué envases aceptan realmente los gestores locales evita falsas expectativas y optimiza la recolección selectiva en los centros cantonales.<br><br>Siempre que puedas, reemplaza botellas y bolsas desechables por envases reutilizables: reducir en origen sigue siendo el paso más efectivo.'
    ],
    6 => [
        'titulo' => 'El impacto de las pilas y baterías: ¿Por qué nunca van al basurero común?',
        'fecha' => '25 de Noviembre, 2026',
        'lectura' => '4 min de lectura',
        'categoria' => 'Tecnología y Residuos',
        'imagen' => 'public/img/blog-6.jpg',
        'claves' => [
            'Almacena las pilas gastadas en un frasco plástico seco lejos del calor y la humedad.',
            'Cubre los polos de baterías de litio o 9V con cinta aislante para evitar cortocircuitos.',
            'Deposítalas únicamente en buzones especiales o campañas autorizadas.'
        ],
        'contenido' => 'Una sola pila botón de reloj puede contaminar miles de litros de agua debido a los metales pesados que contiene en su interior. Al ser dispuestas en vertederos comunes, la corrosión de su carcasa libera estos elementos al suelo.<br><br>Es fundamental utilizar los contenedores especiales para pilas instalados en puntos estratégicos de la provincia y evitar guardarlas en cajones donde puedan sufrir daños físicos.<br><br>Nunca intentes quemar ni abrir una batería usada; llévala acumulada en un recipiente cerrado cuando visites una campaña de manejo especial.'
    ],
    7 => [
        'titulo' => 'Moda circular y consumo responsable: Dale una segunda vida a tu ropa',
        'fecha' => '03 de Diciembre, 2026',
        'lectura' => '5 min de lectura',
        'categoria' => 'Sostenibilidad',
        'imagen' => 'public/img/blog-7.jpg',
        'claves' => [
            'Separa las prendas en buen estado para donación o intercambio comunitario.',
            'Reutiliza telas de algodón deterioradas como paños de limpieza en casa.',
            'Prioriza prendas duraderas y reparables frente a compras impulsivas.'
        ],
        'contenido' => 'La industria de la confección rápida (fast fashion) genera enormes huellas hídricas y de carbono. Adoptar la moda circular significa comprar con mayor conciencia, reparar prendas deterioradas o participar en ferias de trueque local.<br><br>Darle una segunda oportunidad a la ropa reduce directamente la cantidad de textiles que terminan anualmente en los rellenos sanitarios del país.<br><br>Antes de desechar una prenda, evalúa si un ajuste sencillo o una donación local puede alargar su vida útil varios años más.'
    ],
    8 => [
        'titulo' => 'Economía circular en Cartago: Iniciativas locales que están marcando pauta',
        'fecha' => '12 de Diciembre, 2026',
        'lectura' => '5 min de lectura',
        'categoria' => 'Comunidad',
        'imagen' => 'public/img/blog-8.jpg',
        'claves' => [
            'Separar limpio en casa abastece de materia prima de calidad a emprendimientos locales.',
            'Apoyar productos elaborados con material recuperado fortalece la economía del cantón.',
            'Cada entrega en un centro de acopio alimenta la cadena de valorización.'
        ],
        'contenido' => 'El cantón de Cartago alberga diversas iniciativas impulsadas por emprendedores y asociaciones que transforman residuos plásticos en madera sintética, tarimas o accesorios de diseño.<br><br>Estas acciones demuestran que la gestión ambiental sostenible no solo protege los recursos naturales, sino que también dinamiza la economía local y genera empleos verdes.<br><br>Cuando entregas tus materiales clasificados y secos, facilitas que estos proyectos locales trabajen con insumos limpios y eficientes.'
    ],
    9 => [
        'titulo' => 'El poder del voluntariado: Campañas de limpieza en barrios y ríos de Cartago',
        'fecha' => '20 de Diciembre, 2026',
        'lectura' => '4 min de lectura',
        'categoria' => 'Comunidad',
        'imagen' => 'public/img/blog-9.jpg',
        'claves' => [
            'Participa en las jornadas organizadas por asociaciones de desarrollo y comités ambientales.',
            'Lleva guantes resistentes, hidratación y calzado cerrado cuando te sumes a una limpieza.',
            'Comparte la información de fechas y puntos de encuentro con tus vecinos.'
        ],
        'contenido' => 'La participación ciudadana es el motor principal detrás de la limpieza de los cauces de los ríos Purires, Reventado y Taras. Las jornadas de voluntariado demuestran el sentido de pertenencia de los brumosos hacia su entorno natural.<br><br>Involucrar a las nuevas generaciones en estas actividades asegura un futuro con mayor conciencia ecológica y respeto por los recursos hídricos.<br><br>Desde nuestra sección de contacto puedes avisarnos si tu comunidad organizará una próxima jornada para darle visibilidad.'
    ]
];

$art = $articulos[$idArticulo] ?? $articulos[1];
$tituloPagina = $art['titulo'] . ' | Blog Verde';

$idAnterior = $idArticulo > 1 ? $idArticulo - 1 : null;
$idSiguiente = $idArticulo < count($articulos) ? $idArticulo + 1 : null;

$relacionados = [];
foreach ($articulos as $idItem => $item) {
    if ($idItem !== $idArticulo) {
        $relacionados[$idItem] = $item;
    }
    if (count($relacionados) === 4) {
        break;
    }
}

require_once __DIR__ . '/views/layouts/header.php';
?>

<style>
    .encabezado-articulo-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(21, 115, 71, 0.15), transparent 45%),
            linear-gradient(180deg, #e8f5ee 0%, #f6f7f5 100%);
        border-bottom: 1px solid var(--rc-borde);
    }
    [data-bs-theme="dark"] .encabezado-articulo-rc {
        background:
            radial-gradient(circle at 90% 25%, rgba(47, 179, 115, 0.16), transparent 45%),
            linear-gradient(180deg, #17221c 0%, #121619 100%);
        border-bottom-color: #2b3035;
    }
    .cuerpo-articulo-rc {
        border-top: 4px solid var(--bs-primary) !important;
    }
    .caja-claves-rc {
        background-color: var(--rc-verde-suave);
        border: 1px solid rgba(21, 115, 71, 0.22);
        border-left: 4px solid var(--bs-primary);
    }
    [data-bs-theme="dark"] .caja-claves-rc {
        background-color: rgba(47, 179, 115, 0.08);
        border-color: rgba(47, 179, 115, 0.25);
        border-left-color: #2fb373;
    }
    .panel-lateral-art {
        background-color: #ffffff;
        border: 1px solid var(--rc-borde);
        border-top: 4px solid var(--bs-primary);
    }
    [data-bs-theme="dark"] .panel-lateral-art {
        background-color: #1e242b;
        border-color: #2b3035;
        border-top-color: #2fb373;
    }
    .item-relacionado-art {
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .item-relacionado-art:hover {
        background-color: var(--rc-verde-suave);
        transform: translateX(2px);
    }
    [data-bs-theme="dark"] .item-relacionado-art:hover {
        background-color: rgba(47, 179, 115, 0.1);
    }
    .cta-articulo-verde {
        background-color: #157347;
        background-image: linear-gradient(135deg, #0d4a2e 0%, #157347 100%);
        color: #ffffff;
    }
</style>

<!-- Encabezado con presencia verde institucional -->
<div class="encabezado-articulo-rc py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success fw-medium">Inicio</a></li>
                <li class="breadcrumb-item"><a href="/blog.php" class="text-decoration-none text-success fw-medium">Blog Verde</a></li>
                <li class="breadcrumb-item active text-secondary" aria-current="page">Guía #<?= (int) $idArticulo ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div style="max-width: 820px;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-success text-white px-3 py-1 rounded-pill fw-semibold small">
                        <?= htmlspecialchars($art['categoria']) ?>
                    </span>
                    <span class="small text-secondary">
                        <i class="bi bi-calendar3 text-success me-1"></i><?= htmlspecialchars($art['fecha']) ?>
                        · <i class="bi bi-clock ms-1 me-1"></i><?= htmlspecialchars($art['lectura']) ?>
                    </span>
                </div>
                <h1 class="h2 fw-bold mb-0 lh-sm"><?= htmlspecialchars($art['titulo']) ?></h1>
            </div>

            <a href="/blog.php" class="btn btn-success btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver al Blog
            </a>
        </div>
    </div>
</div>

<section class="container pb-5">
    <div class="row g-4 align-items-start">
        <!-- Columna Izquierda: Contenido Completo del Artículo -->
        <div class="col-lg-8">
            <article class="bg-white rounded-4 shadow-sm border cuerpo-articulo-rc overflow-hidden mb-4">
                <!-- Imagen Principal -->
                <div style="max-height: 400px; overflow: hidden;">
                    <img
                        src="<?= htmlspecialchars($art['imagen']) ?>"
                        alt="<?= htmlspecialchars($art['titulo']) ?>"
                        class="w-100 h-100 object-fit-cover"
                    >
                </div>

                <div class="p-4 p-md-5">
                    <!-- Resumen de puntos clave -->
                    <?php if (!empty($art['claves'])): ?>
                        <div class="p-3 p-md-4 rounded-3 caja-claves-rc mb-4">
                            <h2 class="h6 fw-bold text-success mb-2">
                                <i class="bi bi-check2-circle me-1"></i> Puntos clave para aplicar hoy
                            </h2>
                            <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                                <?php foreach ($art['claves'] as $clave): ?>
                                    <li><?= htmlspecialchars($clave) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Texto del artículo -->
                    <div class="lh-lg fs-6 mb-4">
                        <?= $art['contenido'] ?>
                    </div>

                    <!-- Barra inferior de compartir / utilidad -->
                    <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                        <span class="text-secondary">
                            <i class="bi bi-geo-alt-fill text-success me-1"></i> Reciclaje Cartago · Educación Ambiental
                        </span>

                        <button type="button" id="btnCopiarEnlaceArt" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-link-45deg me-1"></i> Copiar enlace de la guía
                        </button>
                    </div>
                </div>
            </article>

            <!-- Navegación entre artículo anterior y siguiente -->
            <div class="row g-3">
                <div class="col-sm-6">
                    <?php if ($idAnterior !== null): ?>
                        <a href="/articulo.php?id=<?= $idAnterior ?>" class="d-block p-3 rounded-4 bg-white border shadow-sm text-decoration-none h-100 tarjeta-hover">
                            <span class="small text-success fw-semibold d-block mb-1">
                                <i class="bi bi-arrow-left me-1"></i> Guía anterior
                            </span>
                            <span class="small fw-bold text-dark d-block">
                                <?= htmlspecialchars($articulos[$idAnterior]['titulo']) ?>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="col-sm-6">
                    <?php if ($idSiguiente !== null): ?>
                        <a href="/articulo.php?id=<?= $idSiguiente ?>" class="d-block p-3 rounded-4 bg-white border shadow-sm text-decoration-none text-sm-end h-100 tarjeta-hover">
                            <span class="small text-success fw-semibold d-block mb-1">
                                Siguiente guía <i class="bi bi-arrow-right ms-1"></i>
                            </span>
                            <span class="small fw-bold text-dark d-block">
                                <?= htmlspecialchars($articulos[$idSiguiente]['titulo']) ?>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Otras guías + Acceso al directorio -->
        <aside class="col-lg-4">
            <!-- Otras guías del blog -->
            <div class="rounded-4 p-4 shadow-sm panel-lateral-art mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-journal-bookmark-fill text-success me-1"></i> Otras guías verdes
                    </h2>
                    <a href="/blog.php" class="small fw-semibold text-success text-decoration-none">Ver todas</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    <?php foreach ($relacionados as $idRel => $rel): ?>
                        <a
                            href="/articulo.php?id=<?= (int) $idRel ?>"
                            class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none border item-relacionado-art"
                        >
                            <img
                                src="<?= htmlspecialchars($rel['imagen']) ?>"
                                alt="<?= htmlspecialchars($rel['titulo']) ?>"
                                width="56"
                                height="56"
                                class="rounded-3 object-fit-cover flex-shrink-0"
                            >
                            <div class="min-w-0">
                                <span class="d-block text-success fw-semibold" style="font-size: 0.72rem;">
                                    <?= htmlspecialchars($rel['categoria']) ?>
                                </span>
                                <h3 class="small fw-bold text-dark mb-0" style="line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($rel['titulo']) ?>
                                </h3>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bloque verde hacia el directorio -->
            <div class="rounded-4 p-4 shadow-sm cta-articulo-verde">
                <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 small mb-2">
                    Directorio en Cartago
                </span>
                <h2 class="h5 fw-bold text-white mb-2">¿Listo para entregar tus materiales?</h2>
                <p class="small text-white-50 mb-3">
                    Ubica centros de acopio fijos y campañas mensuales activas cerca de tu distrito.
                </p>
                <div class="d-flex flex-column gap-2">
                    <a href="/puntos-acopio.php" class="btn btn-light text-success btn-sm rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-geo-alt-fill me-1"></i> Explorar puntos de acopio
                    </a>
                    <a href="/contacto.php" class="btn btn-outline-light btn-sm rounded-pill px-4 py-2 fw-semibold">
                        Reportar o sugerir punto
                    </a>
                </div>
            </div>
        </aside>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnCopiar = document.getElementById('btnCopiarEnlaceArt');
    if (!btnCopiar) return;

    btnCopiar.addEventListener('click', function () {
        if (navigator.clipboard && window.location.href) {
            navigator.clipboard.writeText(window.location.href).then(function () {
                const original = btnCopiar.innerHTML;
                btnCopiar.innerHTML = '<i class="bi bi-check2 me-1"></i> Enlace copiado';
                btnCopiar.classList.remove('btn-outline-success');
                btnCopiar.classList.add('btn-success');
                setTimeout(function () {
                    btnCopiar.innerHTML = original;
                    btnCopiar.classList.remove('btn-success');
                    btnCopiar.classList.add('btn-outline-success');
                }, 2200);
            });
        }
    });
});
</script>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>