<?php
$idArticulo = $_GET['id'] ?? 1;

$articulos = [
    1 => [
        'titulo' => 'Guía definitiva: ¿Cómo separar los residuos en casa sin morir en el intento?',
        'fecha' => '15 de Octubre, 2026',
        'categoria' => 'Educación Hogar',
        'imagen' => 'public/img/blog-1.jpg',
        'contenido' => 'Separar los residuos en el hogar puede parecer una tarea abrumadora al principio, pero con un sistema adecuado se vuelve un hábito automático. Lo primero es contar con dos recipientes principales diferenciados: valorizables (plásticos, cartón, latas) y ordinarios.<br><br><strong>Regla de oro:</strong> Todo envase que vaya al centro de acopio debe estar seco y libre de restos orgánicos. Enjuagar rápidamente un envase de leche o limpiar una lata evita malos olores en casa y asegura que el material no se contamine para su posterior reciclaje en Cartago.'
    ],
    2 => [
        'titulo' => 'El peligro silencioso: ¿Qué pasa cuando tiras aceite por el fregadero?',
        'fecha' => '22 de Octubre, 2026',
        'categoria' => 'Impacto Ambiental',
        'imagen' => 'public/img/blog-2.jpg',
        'contenido' => 'El aceite vegetal que utilizamos para cocinar es uno de los contaminantes domésticos más agresivos. Al verterlo por el caño, este se adhiere a las tuberías provocando obstrucciones y, al llegar a los cuerpos de agua, crea una película impermeable que impide el oxígeno para la vida acuática.<br><br><strong>La solución:</strong> Deja enfriar el aceite, colócalo con la ayuda de un embudo en una botella plástica con tapa y, cuando esté llena, llévala a los puntos de acopio municipales autorizados.'
    ],
    3 => [
        'titulo' => 'Residuos Electrónicos (E-Waste): ¿Dónde deben entregarse en Cartago?',
        'fecha' => '02 de Noviembre, 2026',
        'categoria' => 'Tecnología y Residuos',
        'imagen' => 'public/img/blog-3.jpg',
        'contenido' => 'Los aparatos eléctricos y electrónicos obsoletos contienen componentes peligrosos como plomo, mercurio y cadmio, los cuales no deben mezclarse con la basura común bajo ninguna circunstancia.<br><br>En el cantón de Cartago se habilitan periódicamente campañas especiales de recolección de rezago electrónico en coordinación con los comités locales y planteles municipales. Mantente atento a nuestro directorio para conocer las fechas de estas campañas.'
    ],
    4 => [
        'titulo' => 'Compostaje casero: Transforma tus residuos orgánicos en abono fértil',
        'fecha' => '10 de Noviembre, 2026',
        'categoria' => 'Educación Hogar',
        'imagen' => 'public/img/blog-4.jpg',
        'contenido' => 'El compostaje es el proceso natural de descomposición de la materia orgánica mediante el cual bacterias y hongos transforman restos de frutas, verduras y hojas secas en un nutriente excepcional para las plantas.<br><br>Para iniciar en casa, mantén una proporción equilibrada entre materiales húmedos (restos de cocina verdes) y materiales secos (cartón triturado o ramas secas) para evitar malos olores y acelerar el proceso.'
    ],
    5 => [
        'titulo' => 'Mitos y realidades sobre los plásticos de un solo uso en Costa Rica',
        'fecha' => '18 de Noviembre, 2026',
        'categoria' => 'Impacto Ambiental',
        'imagen' => 'public/img/blog-5.jpg',
        'contenido' => 'No todos los plásticos se procesan de la misma manera. En Costa Rica, la legislación y la capacidad de las plantas recicladoras se enfocan principalmente en los polímeros termoplásticos identificados con los números 1 (PET) y 2 (PEHD).<br><br>Conocer qué envases aceptan realmente los gestores locales evita falsas expectativas y optimiza la recolección selectiva en los centros cantonales.'
    ],
    6 => [
        'titulo' => 'El impacto de las pilas y baterías: ¿Por qué nunca van al basurero común?',
        'fecha' => '25 de Noviembre, 2026',
        'categoria' => 'Tecnología y Residuos',
        'imagen' => 'public/img/blog-6.jpg',
        'contenido' => 'Una sola pila botón de reloj puede contaminar miles de litros de agua debido a los metales pesados que contiene en su interior. Al ser dispuestas en vertederos comunes, la corrosión de su carcasa libera estos elementos al suelo.<br><br>Es fundamental utilizar los contenedores especiales para pilas instalados en puntos estratégicos de la provincia y evitar guardarlas en cajones donde puedan sufrir daños físicos.'
    ],
    7 => [
        'titulo' => 'Moda circular y consumo responsable: Dale una segunda vida a tu ropa',
        'fecha' => '03 de Diciembre, 2026',
        'categoria' => 'Sostenibilidad',
        'imagen' => 'public/img/blog-7.jpg',
        'contenido' => 'La industria de la confección rápida (fast fashion) genera enormes huellas hídricas y de carbono. Adoptar la moda circular significa comprar con mayor conciencia, reparar prendas deterioradas o participar en ferias de trueque local.<br><br>Darle una segunda oportunidad a la ropa reduce directamente la cantidad de textiles que terminan anualmente en los rellenos sanitarios del país.'
    ],
    8 => [
        'titulo' => 'Economía circular en Cartago: Iniciativas locales que están marcando pauta',
        'fecha' => '12 de Diciembre, 2026',
        'categoria' => 'Comunidad',
        'imagen' => 'public/img/blog-8.jpg',
        'contenido' => 'El cantón de Cartago alberga diversas iniciativas impulsadas por emprendedores y asociaciones que transforman residuos plásticos en madera sintética, tarimas o accesorios de diseño.<br><br>Estas acciones demuestran que la gestión ambiental sostenible no solo protege los recursos naturales, sino que también dinamiza la economía local y genera empleos verdes.'
    ],
    9 => [
        'titulo' => 'El poder del voluntariado: Campañas de limpieza en barrios y ríos de Cartago',
        'fecha' => '20 de Diciembre, 2026',
        'categoria' => 'Comunidad',
        'imagen' => 'public/img/blog-9.jpg',
        'contenido' => 'La participación ciudadana es el motor principal detrás de la limpieza de los cauces de los ríos Purires, Reventado y Taras. Las jornadas de voluntariado demuestran el sentido de pertenencia de los brumosos hacia su entorno natural.<br><br>Involucrar a las nuevas generaciones en estas actividades asegura un futuro con mayor conciencia ecológica y respeto por los recursos hídricos.'
    ]
];

$art = $articulos[$idArticulo] ?? $articulos[1];
$tituloPagina = $art['titulo'] . ' | Blog Verde';

require_once __DIR__ . '/views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Barra superior de navegación interna -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <a href="/blog.php" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Blog
                </a>
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold">
                    <?= $art['categoria'] ?>
                </span>
            </div>

            <!-- Título y Fecha -->
            <h1 class="fw-bold text-dark display-6 mb-3 lh-sm"><?= $art['titulo'] ?></h1>
            <div class="text-muted small mb-4">
                <i class="bi bi-calendar3 me-1 text-success"></i> Publicado el <?= $art['fecha'] ?> • Municipalidad de Cartago
            </div>

            <!-- Imagen Principal del Artículo -->
            <div class="mb-4 overflow-hidden rounded-4 shadow-sm bg-light" style="max-height: 420px;">
                <img src="<?= $art['imagen'] ?>" alt="<?= htmlspecialchars($art['titulo']) ?>" class="w-100 h-100 object-fit-cover">
            </div>

            <!-- Cuerpo del artículo -->
            <div class="content text-secondary lh-lg fs-6 bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-4">
                <?= $art['contenido'] ?>
            </div>

            <!-- Caja inferior de navegación -->
            <div class="pt-3 d-flex justify-content-between align-items-center">
                <a href="/blog.php" class="btn btn-outline-secondary rounded-pill btn-sm px-4">
                    <i class="bi bi-arrow-left me-1"></i> Ver más artículos
                </a>
                <span class="text-muted small">Municipalidad de Cartago • Educación Ambiental</span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/layouts/header.php'; ?>
<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>