<!-- Asistente Inteligente Municipal (Widget Flotante de Cero Consumo) -->
<div id="asistente-ia-wrapper" class="position-fixed bottom-0 end-0 m-4" style="z-index: 1080;">
    <!-- Botón Flotante con Icono -->
    <button id="btnAbrirAsistente" class="btn btn-success rounded-circle shadow-lg d-flex align-items-center justify-content-center p-0" style="width: 60px; height: 60px; transition: transform 0.3s ease;" title="Asistente Ambiental">
        <i class="bi bi-robot fs-3 text-white"></i>
    </button>

    <!-- Ventana de Chat -->
    <div id="ventanaAsistente" class="card border-0 shadow-lg rounded-4 d-none bg-white overflow-hidden" style="width: 350px; height: 520px; position: absolute; bottom: 75px; right: 0;">
        <!-- Cabecera del Chat -->
        <div class="bg-success text-white p-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white text-success rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-recycle fs-6"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold small">Asistente Ecológico Cartago</h6>
                    <span class="text-white-50" style="font-size: 0.7rem;"><i class="bi bi-circle-fill text-light fs-xxs me-1" style="font-size: 0.5rem;"></i> En línea</span>
                </div>
            </div>
            <button id="btnCerrarAsistente" class="btn btn-sm text-white p-0" style="font-size: 1.25rem;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Cuerpo de Mensajes -->
        <div id="chatMensajes" class="p-3 overflow-y-auto flex-grow-1 bg-light small" style="max-height: 370px;">
            <div class="d-flex mb-3">
                <div class="bg-white p-3 rounded-4 shadow-sm border text-dark" style="max-width: 88%;">
                    <p class="mb-1 fw-semibold text-success">¡Hola, vecino! 🌿</p>
                    <p class="mb-0 text-secondary">Soy tu asistente virtual municipal. Selecciona una consulta frecuente para ayudarte de inmediato:</p>
                </div>
            </div>

            <!-- Botones de Preguntas Rápidas (Chips ampliados) -->
            <!-- Botones de Preguntas Rápidas (Chips con separación mejorada) -->
            <div class="d-flex flex-column mt-3" id="chipsPreguntas">
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="carton">
                    <i class="bi bi-box2 me-1"></i> ¿Qué hago con el cartón de pizza con grasa?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="aceite">
                    <i class="bi bi-droplet-half me-1"></i> ¿Dónde se desecha el aceite de cocina usado?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="vidrio">
                    <i class="bi bi-slash-circle me-1"></i> ¿Reciben espejos o bombillos en los centros?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="electronicos">
                    <i class="bi bi-cpu me-1"></i> ¿Dónde descarto aparatos electrónicos viejos?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="pilas">
                    <i class="bi bi-battery-half me-1"></i> ¿Cómo se deben entregar las pilas usadas?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-2" data-id="plasticos">
                    <i class="bi bi-recycle me-1"></i> ¿Qué tipos de plástico son aceptados?
                </button>
                <button class="btn btn-sm btn-outline-success text-start rounded-pill px-3 py-2 bg-white fw-semibold small pregunta-chip mb-1" data-id="horarios">
                    <i class="bi bi-calendar-event me-1"></i> ¿Cómo funcionan las campañas móviles?
                </button>
            </div>
        </div>

        <!-- Pie -->
        <div class="p-2 bg-white border-top text-center text-muted" style="font-size: 0.7rem;">
            Municipalidad de Cartago • Gestión de Residuos
        </div>
    </div>
</div>

<!-- Estilo CSS para asegurar visibilidad al pasar el cursor (hover) -->
<style>
    .pregunta-chip:hover {
        background-color: #198754 !important;
        color: #ffffff !important;
    }
</style>

<!-- Script del comportamiento -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnAbrir = document.getElementById('btnAbrirAsistente');
        const btnCerrar = document.getElementById('btnCerrarAsistente');
        const ventana = document.getElementById('ventanaAsistente');
        const chatMensajes = document.getElementById('chatMensajes');
        const chips = document.querySelectorAll('.pregunta-chip');

        // Base de conocimientos ampliada y local
        const respuestasLocal = {
            carton: "El cartón o cajas de pizza con grasa **no se pueden reciclar** con el papel normal porque contaminan el lote. Debes descartarlo en la basura ordinaria o compostarlo si es totalmente orgánico.",
            aceite: "El aceite vegetal usado de cocina nunca debe verterse por el fregadero. Guárdalo en una botella plástica bien cerrada y entrégala en los puntos de acopio municipales autorizados para su correcta valorización.",
            vidrio: "No se aceptan espejos, ventanas, cristales rotos, cerámicas ni bombillos en los centros de acopio comunes, ya que su composición química es distinta. Solo recibimos envases y botellas de vidrio limpios.",
            electronicos: "Los residuos electrónicos (computadoras, cables, celulares, electrodomésticos pequeños) se recolectan en campañas especiales de rezago tecnológico organizadas por la municipalidad o en los planteles autorizados.",
            pilas: "Las pilas y baterías (AA, AAA, botón) contienen metales pesados altamente contaminantes. Deben depositarse exclusivamente en los contenedores especiales de recolección de pilas ubicados en oficinas municipales o centros comerciales.",
            plasticos: "Se aceptan envases plásticos rígidos de polietileno (PET #1 y PEHD #2, como botellas de refrescos, jugos, leche y artículos de limpieza). Deben entregarse completamente **enjuagados, secos y sin tapas**.",
            horarios: "Las campañas mensuales se realizan generalmente los fines de semana en puntos estratégicos (como iglesias o salones comunales). Puedes revisar las fechas exactas en la sección de nuestro directorio público."
        };

        btnAbrir.addEventListener('click', function() {
            ventana.classList.toggle('d-none');
        });

        btnCerrar.addEventListener('click', function() {
            ventana.classList.add('d-none');
        });

        chips.forEach(chip => {
            chip.addEventListener('click', function() {
                const tipo = this.getAttribute('data-id');
                const textoPregunta = this.textContent.trim();

                const htmlUsuario = `
                    <div class="d-flex justify-content-end mb-3">
                        <div class="bg-success text-white p-3 rounded-4 shadow-sm small" style="max-width: 88%;">
                            ${textoPregunta}
                        </div>
                    </div>
                `;
                chatMensajes.insertAdjacentHTML('beforeend', htmlUsuario);
                document.getElementById('chipsPreguntas').style.display = 'none';

                setTimeout(() => {
                    const respuesta = respuestasLocal[tipo] || "Consulta la sección de ayuda general del sitio.";
                    const htmlBot = `
                        <div class="d-flex mb-3">
                            <div class="bg-white p-3 rounded-4 shadow-sm border text-dark small" style="max-width: 88%;">
                                <p class="mb-0 text-secondary">${respuesta}</p>
                            </div>
                        </div>
                    `;
                    chatMensajes.insertAdjacentHTML('beforeend', htmlBot);
                    chatMensajes.scrollTop = chatMensajes.scrollHeight;

                    setTimeout(() => {
                        document.getElementById('chipsPreguntas').style.display = 'flex';
                        chatMensajes.scrollTop = chatMensajes.scrollHeight;
                    }, 800);
                }, 400);

                chatMensajes.scrollTop = chatMensajes.scrollHeight;
            });
        });
    });
</script>