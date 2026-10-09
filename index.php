<?php

// Definimos el título y cargamos el encabezado compartido.
$tituloPagina = 'Inicio | Reciclaje Cartago';
require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Presentamos el propósito del sitio. -->
<section class="inicio-presentacion">
    <div class="container">
        <p class="text-success fw-semibold mb-2">
            Reciclaje en el cantón de Cartago
        </p>

        <h1>Reciclar comienza con información clara</h1>

        <p class="lead mt-3 mb-4">
            Encuentra información para separar tus materiales
            y conocer dónde puedes entregarlos.
        </p>

        <!-- Este enlace lleva a la explicación de las funciones del proyecto. -->
        <a href="#servicios" class="btn btn-success btn-lg">
            Conoce el proyecto
        </a>
    </div>
</section>

<!-- Explicamos las funciones que desarrollaremos en las siguientes etapas. -->
<section id="servicios" class="container py-5">
    <h2 class="fw-bold mb-2">¿Qué podrás hacer?</h2>

    <p class="text-secondary mb-4">
        Estas son las funciones que estamos preparando para facilitar el reciclaje.
    </p>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Puntos de acopio</h3>
                <p>
                    Consulta ubicaciones, horarios e información
                    de los lugares donde puedes entregar tus materiales.
                </p>
            </article>
        </div>

        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Materiales aceptados</h3>
                <p>
                    Revisa qué materiales recibe cada punto
                    y cómo prepararlos antes de entregarlos.
                </p>
            </article>
        </div>

        <div class="col-md-4">
            <article class="tarjeta-servicio">
                <h3>Solicitudes de recolección</h3>
                <p>
                    Solicita una recolección cuando el servicio
                    esté disponible y consulta el estado de tu solicitud.
                </p>
            </article>
        </div>
    </div>
</section>

<?php
// Cerramos la página con el pie compartido.
require_once __DIR__ . '/views/layouts/footer.php';
?>