<?php

// Definimos el título y cargamos el encabezado compartido.
$tituloPagina = 'Inicio | Reciclaje Cartago';
require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Presentación principal con texto e ilustración. -->
<section class="inicio-presentacion">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <p class="text-success fw-semibold mb-2">
                    Reciclaje en el cantón de Cartago
                </p>

                <h1>Reciclar comienza con información clara</h1>

                <p class="lead mt-3 mb-4">
                    Encuentra información para separar tus materiales
                    y conocer dónde puedes entregarlos.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#servicios" class="btn btn-success btn-lg">
                        Conoce el proyecto
                    </a>

                    <a href="#como-funciona" class="btn btn-outline-success btn-lg">
                        Cómo funciona
                    </a>
                </div>
            </div>

            <!-- La imagen se adapta al ancho disponible sin deformarse. -->
            <div class="col-lg-6">
                <img
                    src="/public/img/reciclaje-inicio.png"
                    alt="Ilustración de papel, cartón, botellas y latas separados en recipientes."
                    class="img-fluid rounded-4"
                    width="1536"
                    height="1024"
                    fetchpriority="high"
                >
            </div>

        </div>
    </div>
</section>

<!-- Presentamos las funciones que desarrollaremos progresivamente. -->
<section id="servicios" class="container py-5">
    <h2 class="fw-bold mb-2">¿Qué podrás hacer?</h2>

    <p class="text-secondary mb-4">
        Estamos preparando herramientas para facilitar el reciclaje
        y organizar las solicitudes de recolección.
    </p>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Puntos de acopio</h3>
                <p>
                    Consulta la ubicación y la información de los lugares
                    donde puedes entregar tus materiales.
                </p>
            </article>
        </div>

        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Materiales aceptados</h3>
                <p>
                    Revisa qué materiales recibe cada punto y las condiciones
                    para entregarlos.
                </p>
            </article>
        </div>

        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Solicitudes de recolección</h3>
                <p>
                    El proyecto incluirá un módulo de demostración para
                    solicitar recolecciones y consultar su estado.
                </p>
            </article>
        </div>
    </div>
</section>

<!-- Explicamos los pasos del recorrido del ciudadano. -->
<section id="como-funciona" class="bg-white border-top border-bottom py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Cómo funciona</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <h3 class="h5 text-success">1. Identifica tus materiales</h3>
                <p class="text-secondary mb-0">
                    Separa los materiales que deseas entregar para reciclaje.
                </p>
            </div>

            <div class="col-md-4">
                <h3 class="h5 text-success">2. Consulta un punto de acopio</h3>
                <p class="text-secondary mb-0">
                    Comprueba su ubicación y los materiales que acepta.
                </p>
            </div>

            <div class="col-md-4">
                <h3 class="h5 text-success">3. Prepara tu entrega</h3>
                <p class="text-secondary mb-0">
                    Confirma las condiciones del centro antes de trasladarte.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Las condiciones específicas se consultarán en cada centro. -->
<section id="guia-reciclaje" class="container py-5">
    <h2 class="fw-bold mb-3">Antes de entregar tus materiales</h2>

    <p class="text-secondary mb-0">
        Mantén los materiales separados e identifica qué deseas reciclar.
        Las condiciones de recepción pueden variar entre centros:
        verifica los materiales aceptados y las indicaciones del punto
        de acopio antes de preparar tu entrega.
    </p>
</section>

<?php

// Cargamos el pie de página compartido.
require_once __DIR__ . '/views/layouts/footer.php';
?>