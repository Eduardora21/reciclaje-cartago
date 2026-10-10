<?php
$titulo = 'Contacto y sugerencias | Reciclaje Cartago';

require __DIR__ . '/views/layouts/header.php';
?>

<link rel="stylesheet" href="/public/css/contacto.css">

<section class="contacto-presentacion">
    <div class="container">
        <p class="contacto-etiqueta">Construyamos un directorio útil</p>

        <h1>Contacto y sugerencias</h1>

        <p class="contacto-descripcion mb-0">
            ¿Encontraste información incorrecta o conoces un punto de acopio?
            Cuéntanos para ayudarnos a mejorar Reciclaje Cartago.
        </p>
    </div>
</section>

<section class="container py-5" aria-label="Formulario de contacto">
    <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
            <aside class="contacto-informacion">
                <h2>Tu aporte cuenta</h2>

                <p>
                    Puedes compartir sugerencias sobre el sitio, reportar datos
                    que necesitan actualizarse o recomendar un punto de acopio.
                </p>

                <ul class="contacto-lista">
                    <li>Indica el nombre del centro si consultas sobre uno.</li>
                    <li>Incluye una fuente o enlace si propones actualizar información.</li>
                    <li>Evita compartir información personal sensible.</li>
                </ul>

                <div class="contacto-nota">
                    <h3>¿Cómo funciona?</h3>
                    <p class="mb-0">
                        Al seleccionar “Preparar correo”, se abrirá un borrador
                        en tu aplicación de correo. Podrás revisarlo antes de enviarlo.
                    </p>
                </div>

                <p class="small mt-3 mb-0">
                    Este canal recibe comentarios sobre la plataforma.
                    Para consultar horarios o entregas, contacta directamente
                    al centro de acopio.
                </p>
            </aside>
        </div>

        <div class="col-lg-8">
            <div class="contacto-panel">
                <h2>Escríbenos</h2>

                <p class="text-secondary">
                    Completa los campos. Tu mensaje no se enviará automáticamente.
                </p>

                <!-- La validación del navegador se complementa con JavaScript. -->
                <form id="formulario-contacto">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contacto-nombre" class="form-label">
                                Nombre
                            </label>
                            <input
                                type="text"
                                id="contacto-nombre"
                                name="nombre"
                                class="form-control"
                                autocomplete="name"
                                maxlength="80"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="contacto-correo" class="form-label">
                                Correo de contacto
                            </label>
                            <input
                                type="email"
                                id="contacto-correo"
                                name="correo"
                                class="form-control"
                                autocomplete="email"
                                maxlength="120"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="contacto-motivo" class="form-label">
                                Motivo
                            </label>
                            <select
                                id="contacto-motivo"
                                name="motivo"
                                class="form-select"
                                required
                            >
                                <option value="">Selecciona una opción</option>
                                <option value="Actualizar información de un centro">
                                    Actualizar información de un centro
                                </option>
                                <option value="Sugerir un punto de acopio">
                                    Sugerir un punto de acopio
                                </option>
                                <option value="Reportar un problema del sitio">
                                    Reportar un problema del sitio
                                </option>
                                <option value="Compartir una sugerencia">
                                    Compartir una sugerencia
                                </option>
                                <option value="Otra consulta">Otra consulta</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="contacto-mensaje" class="form-label">
                                Mensaje
                            </label>
                            <textarea
                                id="contacto-mensaje"
                                name="mensaje"
                                class="form-control"
                                rows="7"
                                minlength="10"
                                maxlength="1500"
                                aria-describedby="contacto-mensaje-ayuda"
                                required
                            ></textarea>

                            <div
                                id="contacto-mensaje-ayuda"
                                class="form-text d-flex justify-content-between gap-3"
                            >
                                <span>Escribe entre 10 y 1500 caracteres.</span>
                                <span id="contacto-contador">0 / 1500</span>
                            </div>
                        </div>
                    </div>

                    <div class="contacto-acciones">
                        <button type="submit" class="btn btn-success">
                            Preparar correo
                        </button>

                        <button
                            type="button"
                            id="copiar-mensaje"
                            class="btn btn-outline-success"
                        >
                            Copiar mensaje
                        </button>
                    </div>

                    <!-- Anunciamos los resultados sin borrar los campos. -->
                    <p
                        id="contacto-estado"
                        class="contacto-estado mb-0"
                        role="status"
                        aria-live="polite"
                    ></p>

                    <div id="contacto-copia-manual" class="mt-3" hidden>
                        <label for="contacto-texto-copia" class="form-label">
                            Copia el mensaje con Ctrl + C o desde tu dispositivo
                        </label>
                        <textarea
                            id="contacto-texto-copia"
                            class="form-control"
                            rows="8"
                            readonly
                        ></textarea>
                    </div>

                    <div class="contacto-alternativa">
                        <p class="mb-1">
                            ¿Utilizas el correo desde el navegador?
                            Copia el mensaje y pégalo en un correo nuevo dirigido a:
                        </p>

                        <a href="mailto:ramirezreynosae@gmail.com">
                            ramirezreynosae@gmail.com
                        </a>
                    </div>

                    <noscript>
                        <p class="alert alert-warning mt-3 mb-0">
                            Activa JavaScript para preparar o copiar el mensaje.
                            También puedes escribir directamente al correo indicado.
                        </p>
                    </noscript>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>