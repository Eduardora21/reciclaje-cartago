<?php
$tituloPagina = 'Solicitudes y Contacto | Reciclaje Cartago';
$modoInicial = ($_GET['modo'] ?? '') === 'recoleccion' ? 'recoleccion' : 'recoleccion';
if (($_GET['modo'] ?? '') === 'reporte') {
    $modoInicial = 'reporte';
}

$distritosCartago = [
    'Oriental',
    'Occidental',
    'El Carmen',
    'San Nicolás',
    'Aguacaliente (San Francisco)',
    'Guadalupe (Arenilla)',
    'Corralillo',
    'Tierra Blanca',
    'Dulce Nombre',
    'Llano Grande',
    'Quebradilla',
    'Fuera del cantón (Consultar cobertura)'
];

$materialesSolicitud = [
    'Papel y cartón limpio',
    'Plásticos (#1 PET y #2 PEAD)',
    'Vidrio (botellas y frascos sin tapa)',
    'Aluminio y hojalata',
    'Envases multicapa (Tetra Pak)',
    'Residuos electrónicos (RAEE)',
    'Aceite de cocina usado en botella'
];

require __DIR__ . '/views/layouts/header.php';
?>

<link rel="stylesheet" href="/public/css/contacto.css?v=<?= (int) filemtime(__DIR__ . '/public/css/contacto.css') ?>">

<section class="contacto-presentacion">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-success fw-medium">Inicio</a></li>
                <li class="breadcrumb-item active text-secondary" aria-current="page">Solicitudes y Contacto</li>
            </ol>
        </nav>

        <p class="contacto-etiqueta">
            <i class="bi bi-recycle"></i> Gestión Ciudadana en Cartago
        </p>

        <h1>Solicitudes de recolección y reportes</h1>

        <p class="contacto-descripcion mb-0">
            Registra una solicitud digital para recolección de residuos valorizables en tu distrito o envíanos reportes y sugerencias sobre los centros de acopio.
        </p>
    </div>
</section>

<section class="container py-5" aria-label="Formularios de gestión y contacto">
    <!-- Selector de trámite -->
    <div class="d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Tipo de gestión">
        <button
            type="button"
            id="tabModoRecoleccion"
            class="btn rounded-pill px-4 py-2 fw-semibold <?= $modoInicial === 'recoleccion' ? 'btn-success shadow-sm' : 'btn-outline-success bg-white' ?>"
        >
            <i class="bi bi-truck me-1"></i> Solicitar recolección a domicilio
        </button>
        <button
            type="button"
            id="tabModoReporte"
            class="btn rounded-pill px-4 py-2 fw-semibold <?= $modoInicial === 'reporte' ? 'btn-success shadow-sm' : 'btn-outline-success bg-white' ?>"
        >
            <i class="bi bi-chat-square-text me-1"></i> Reportar punto o sugerencia
        </button>
    </div>

    <div class="row g-4 g-lg-5 align-items-start">
        <!-- Columna Izquierda: Guía y condiciones -->
        <div class="col-lg-4">
            <aside class="contacto-informacion">
                <h2><i class="bi bi-shield-check text-success me-1"></i> Requisitos del trámite</h2>

                <p class="small mb-3">
                    Para agilizar la atención y asignación de rutas en el cantón de Cartago, verifica estos datos antes de confirmar:
                </p>

                <ul class="contacto-lista">
                    <li><strong>Cobertura:</strong> Aplica para los 11 distritos del cantón central de Cartago.</li>
                    <li><strong>Separación previa:</strong> Los materiales deben estar limpios, secos y separados por tipo.</li>
                    <li><strong>Contacto válido:</strong> Incluye un teléfono de 8 dígitos para coordinar la visita.</li>
                    <li><strong>Actualizaciones:</strong> Si reportas un centro, indica su nombre y horario sugerido.</li>
                </ul>

                <div class="contacto-nota mb-3">
                    <h3><i class="bi bi-check2-circle me-1"></i> Confirmación inmediata</h3>
                    <p class="mb-0">
                        Al validar tu solicitud se genera un <strong>comprobante con folio y estado Pendiente</strong>, listo para copiar o abrir en tu correo.
                    </p>
                </div>

                <p class="small text-secondary mb-0">
                    Si prefieres entregar tus residuos personalmente, consulta los 15 puntos activos en el <a href="/puntos-acopio.php" class="text-success fw-semibold">Directorio de Acopio</a>.
                </p>
            </aside>
        </div>

        <!-- Columna Derecha: Formularios -->
        <div class="col-lg-8">
            <!-- MODO 1: Formulario completo de Solicitud de Recolección (Release 2 del documento) -->
            <div id="bloqueFormRecoleccion" class="contacto-panel" <?= $modoInicial !== 'recoleccion' ? 'hidden' : '' ?>>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <h2 class="mb-0">Solicitud de recolección a domicilio</h2>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 small">
                        Cobertura Cantón de Cartago
                    </span>
                </div>

                <p class="text-secondary small mb-4">
                    Completa los datos obligatorios (<span class="text-danger fw-bold">*</span>) para registrar el tipo de material, cantidad estimada y punto de retiro.
                </p>

                <form id="formSolicitudRecoleccion" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="sol-nombre" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" id="sol-nombre" class="form-control" placeholder="Ej. Javid Jahir Velazquez" maxlength="90" required>
                        </div>

                        <div class="col-md-6">
                            <label for="sol-telefono" class="form-label">Teléfono de contacto (8 dígitos) <span class="text-danger">*</span></label>
                            <input type="tel" id="sol-telefono" class="form-control" placeholder="Ej. 88451234" pattern="[0-9]{8}" maxlength="8" required>
                        </div>

                        <div class="col-md-6">
                            <label for="sol-correo" class="form-label">Correo electrónico (opcional)</label>
                            <input type="email" id="sol-correo" class="form-control" placeholder="correo@ejemplo.com" maxlength="120">
                        </div>

                        <div class="col-md-6">
                            <label for="sol-distrito" class="form-label">Distrito de Cartago <span class="text-danger">*</span></label>
                            <select id="sol-distrito" class="form-select" required>
                                <option value="">Selecciona tu distrito</option>
                                <?php foreach ($distritosCartago as $dist): ?>
                                    <option value="<?= htmlspecialchars($dist) ?>"><?= htmlspecialchars($dist) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Aviso dinámico si está fuera de cobertura -->
                        <div class="col-12" id="alertaCoberturaDistrito" hidden>
                            <div class="alert alert-warning small mb-0 rounded-3">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                <strong>Fuera del cantón central:</strong> La recolección domiciliaria regular cubre los 11 distritos del cantón de Cartago. Puedes enviar la consulta para verificar campañas especiales o acercarte a un centro fijo.
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="sol-direccion" class="form-label">Dirección exacta y señas <span class="text-danger">*</span></label>
                            <input type="text" id="sol-direccion" class="form-control" placeholder="Barrio, calle, número de casa o referencia cercana..." maxlength="220" required>
                        </div>

                        <!-- Selección múltiple de materiales -->
                        <div class="col-12">
                            <label class="form-label d-block mb-2">
                                Tipo(s) de material a entregar <span class="text-danger">*</span>
                            </label>
                            <div class="row g-2 p-3 rounded-3 border bg-light" id="grupoMaterialesSolicitud">
                                <?php foreach ($materialesSolicitud as $i => $mat): ?>
                                    <div class="col-md-6">
                                        <div class="form-check mb-0 small">
                                            <input class="form-check-input chk-material-sol" type="checkbox" value="<?= htmlspecialchars($mat) ?>" id="matSol<?= $i ?>">
                                            <label class="form-check-label" for="matSol<?= $i ?>">
                                                <?= htmlspecialchars($mat) ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="sol-cantidad" class="form-label">Cantidad aproximada <span class="text-danger">*</span></label>
                            <input type="number" id="sol-cantidad" class="form-control" min="1" max="500" placeholder="Ej. 3" required>
                        </div>

                        <div class="col-md-4">
                            <label for="sol-unidad" class="form-label">Unidad de medida <span class="text-danger">*</span></label>
                            <select id="sol-unidad" class="form-select" required>
                                <option value="Bolsas medianas">Bolsas medianas</option>
                                <option value="Sacos grandes">Sacos grandes</option>
                                <option value="Cajas de cartón">Cajas de cartón</option>
                                <option value="Kilogramos (aprox.)">Kilogramos (aprox.)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="sol-horario" class="form-label">Franja horaria preferida <span class="text-danger">*</span></label>
                            <select id="sol-horario" class="form-select" required>
                                <option value="Mañana (7:30 a.m. - 12:00 m.d.)">Mañana (7:30 a.m. - 12:00 m.d.)</option>
                                <option value="Tarde (1:00 p.m. - 4:30 p.m.)">Tarde (1:00 p.m. - 4:30 p.m.)</option>
                                <option value="Cualquier horario hábil">Cualquier horario hábil</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="sol-notas" class="form-label">Observaciones adicionales (opcional)</label>
                            <textarea id="sol-notas" class="form-control" rows="3" maxlength="500" placeholder="Indica si hay portón eléctrico, horario específico o detalle de volumen..."></textarea>
                        </div>
                    </div>

                    <div class="contacto-acciones">
                        <button type="submit" class="btn btn-success shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Generar solicitud y preparar envío
                        </button>
                        <button type="button" id="btnCopiarSolicitud" class="btn btn-outline-success">
                            <i class="bi bi-clipboard me-1"></i> Copiar resumen
                        </button>
                    </div>

                    <div id="estadoSolicitudRecoleccion" class="mt-3" hidden></div>
                </form>
            </div>

            <!-- MODO 2: Formulario de Reporte de Punto o Sugerencia -->
            <div id="bloqueFormReporte" class="contacto-panel" <?= $modoInicial !== 'reporte' ? 'hidden' : '' ?>>
                <h2>Reportar punto o enviar sugerencia</h2>

                <p class="text-secondary small mb-4">
                    Completa los campos para actualizar datos de un centro de acopio o sugerir un nuevo punto en Cartago.
                </p>

                <form id="formulario-contacto">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contacto-nombre" class="form-label">Nombre</label>
                            <input
                                type="text"
                                id="contacto-nombre"
                                name="nombre"
                                class="form-control"
                                placeholder="Tu nombre"
                                autocomplete="name"
                                maxlength="80"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="contacto-correo" class="form-label">Correo de contacto</label>
                            <input
                                type="email"
                                id="contacto-correo"
                                name="correo"
                                class="form-control"
                                placeholder="correo@ejemplo.com"
                                autocomplete="email"
                                maxlength="120"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="contacto-motivo" class="form-label">Motivo</label>
                            <select id="contacto-motivo" name="motivo" class="form-select" required>
                                <option value="">Selecciona una opción</option>
                                <option value="Actualizar información de un centro">Actualizar información de un centro</option>
                                <option value="Sugerir un punto de acopio">Sugerir un punto de acopio</option>
                                <option value="Reportar un problema del sitio">Reportar un problema del sitio</option>
                                <option value="Compartir una sugerencia">Compartir una sugerencia</option>
                                <option value="Otra consulta">Otra consulta</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="contacto-mensaje" class="form-label">Mensaje</label>
                            <textarea
                                id="contacto-mensaje"
                                name="mensaje"
                                class="form-control"
                                rows="6"
                                minlength="10"
                                maxlength="1500"
                                placeholder="Describe los detalles del punto, horario o sugerencia..."
                                aria-describedby="contacto-mensaje-ayuda"
                                required
                            ></textarea>

                            <div id="contacto-mensaje-ayuda" class="form-text d-flex justify-content-between gap-3">
                                <span>Escribe entre 10 y 1500 caracteres.</span>
                                <span id="contacto-contador" class="fw-semibold text-success">0 / 1500</span>
                            </div>
                        </div>
                    </div>

                    <div class="contacto-acciones">
                        <button type="submit" class="btn btn-success shadow-sm">
                            <i class="bi bi-send me-1"></i> Preparar correo
                        </button>

                        <button type="button" id="copiar-mensaje" class="btn btn-outline-success">
                            <i class="bi bi-clipboard me-1"></i> Copiar mensaje
                        </button>
                    </div>

                    <p id="contacto-estado" class="contacto-estado mb-0" role="status" aria-live="polite"></p>

                    <div id="contacto-copia-manual" class="mt-3" hidden>
                        <label for="contacto-texto-copia" class="form-label">
                            Copia el mensaje con Ctrl + C o desde tu dispositivo
                        </label>
                        <textarea id="contacto-texto-copia" class="form-control" rows="8" readonly></textarea>
                    </div>

                    <div class="contacto-alternativa">
                        <p class="mb-1">
                            <i class="bi bi-envelope text-success me-1"></i>
                            ¿Utilizas el correo desde el navegador? Copia el mensaje y pégalo en un correo nuevo dirigido a:
                        </p>
                        <a href="mailto:ramirezreynosae@gmail.com">ramirezreynosae@gmail.com</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabRec = document.getElementById('tabModoRecoleccion');
    const tabRep = document.getElementById('tabModoReporte');
    const bloqueRec = document.getElementById('bloqueFormRecoleccion');
    const bloqueRep = document.getElementById('bloqueFormReporte');

    function activarModo(modo) {
        const esRec = modo === 'recoleccion';
        bloqueRec.hidden = !esRec;
        bloqueRep.hidden = esRec;

        tabRec.className = esRec
            ? 'btn rounded-pill px-4 py-2 fw-semibold btn-success shadow-sm'
            : 'btn rounded-pill px-4 py-2 fw-semibold btn-outline-success bg-white';
        tabRep.className = !esRec
            ? 'btn rounded-pill px-4 py-2 fw-semibold btn-success shadow-sm'
            : 'btn rounded-pill px-4 py-2 fw-semibold btn-outline-success bg-white';
    }

    if (tabRec) tabRec.addEventListener('click', function () { activarModo('recoleccion'); });
    if (tabRep) tabRep.addEventListener('click', function () { activarModo('reporte'); });

    // Validación y generación de solicitud de recolección
    const formSol = document.getElementById('formSolicitudRecoleccion');
    const selDistrito = document.getElementById('sol-distrito');
    const alertaCobertura = document.getElementById('alertaCoberturaDistrito');
    const estadoSol = document.getElementById('estadoSolicitudRecoleccion');
    const btnCopiarSol = document.getElementById('btnCopiarSolicitud');

    if (selDistrito && alertaCobertura) {
        selDistrito.addEventListener('change', function () {
            alertaCobertura.hidden = !selDistrito.value.startsWith('Fuera del cantón');
        });
    }

    function construirResumenSolicitud() {
        const nombre = document.getElementById('sol-nombre').value.trim();
        const telefono = document.getElementById('sol-telefono').value.trim();
        const correo = document.getElementById('sol-correo').value.trim();
        const distrito = selDistrito.value.trim();
        const direccion = document.getElementById('sol-direccion').value.trim();
        const cantidad = document.getElementById('sol-cantidad').value.trim();
        const unidad = document.getElementById('sol-unidad').value;
        const horario = document.getElementById('sol-horario').value;
        const notas = document.getElementById('sol-notas').value.trim();

        const materiales = [];
        document.querySelectorAll('.chk-material-sol:checked').forEach(function (chk) {
            materiales.push(chk.value);
        });

        const errores = [];
        if (nombre.length < 3) errores.push('Ingresa tu nombre completo.');
        if (!/^[0-9]{8}$/.test(telefono)) errores.push('Ingresa un teléfono válido de 8 dígitos.');
        if (!distrito) errores.push('Selecciona un distrito de Cartago.');
        if (direccion.length < 8) errores.push('Ingresa una dirección y señas más detalladas.');
        if (materiales.length === 0) errores.push('Selecciona al menos un tipo de material.');
        if (!cantidad || parseInt(cantidad, 10) < 1) errores.push('Indica una cantidad aproximada válida.');

        if (errores.length > 0) {
            estadoSol.hidden = false;
            estadoSol.innerHTML = '<div class="alert alert-danger small rounded-3 mb-0"><strong>Revisa los siguientes campos:</strong><ul class="mb-0 mt-1">' +
                errores.map(function (e) { return '<li>' + e + '</li>'; }).join('') +
                '</ul></div>';
            return null;
        }

        const folio = 'RC-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
        const resumen =
            'SOLICITUD DE RECOLECCIÓN - RECICLAJE CARTAGO\n' +
            'Folio: ' + folio + '\n' +
            'Estado inicial: Pendiente de programación\n' +
            '----------------------------------------\n' +
            'Solicitante: ' + nombre + '\n' +
            'Teléfono: ' + telefono + '\n' +
            (correo ? 'Correo: ' + correo + '\n' : '') +
            'Distrito: ' + distrito + '\n' +
            'Dirección: ' + direccion + '\n' +
            'Materiales: ' + materiales.join(', ') + '\n' +
            'Cantidad estimada: ' + cantidad + ' ' + unidad + '\n' +
            'Franja horaria: ' + horario + '\n' +
            (notas ? 'Observaciones: ' + notas + '\n' : '');

        return { folio: folio, resumen: resumen, distrito: distrito, materiales: materiales };
    }

    if (formSol) {
        formSol.addEventListener('submit', function (e) {
            e.preventDefault();
            const datos = construirResumenSolicitud();
            if (!datos) return;

            const mailtoHref = 'mailto:ramirezreynosae@gmail.com?subject=' +
                encodeURIComponent('Solicitud de Recolección (' + datos.folio + ') - ' + datos.distrito) +
                '&body=' + encodeURIComponent(datos.resumen);

            estadoSol.hidden = false;
            estadoSol.innerHTML =
                '<div class="p-3 p-md-4 rounded-4 bg-success bg-opacity-10 border border-success border-opacity-25 small">' +
                    '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">' +
                        '<span class="fw-bold text-success"><i class="bi bi-check-circle-fill me-1"></i>Solicitud validada · Folio ' + datos.folio + '</span>' +
                        '<span class="badge bg-warning bg-opacity-25 text-warning-emphasis rounded-pill px-3 py-1">Estado: Pendiente</span>' +
                    '</div>' +
                    '<p class="text-secondary mb-2">Tu solicitud quedó lista con todos los datos completos para <strong>' + datos.distrito + '</strong> (' + datos.materiales.length + ' material/es).</p>' +
                    '<div class="d-flex flex-wrap gap-2">' +
                        '<a href="' + mailtoHref + '" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold"><i class="bi bi-envelope-fill me-1"></i> Abrir borrador en mi correo</a>' +
                    '</div>' +
                '</div>';
        });
    }

    if (btnCopiarSol) {
        btnCopiarSol.addEventListener('click', function () {
            const datos = construirResumenSolicitud();
            if (!datos) return;

            if (navigator.clipboard) {
                navigator.clipboard.writeText(datos.resumen).then(function () {
                    estadoSol.hidden = false;
                    estadoSol.innerHTML = '<div class="alert alert-success small rounded-3 mb-0"><i class="bi bi-clipboard-check me-1"></i>Resumen de la solicitud <strong>' + datos.folio + '</strong> copiado al portapapeles.</div>';
                });
            }
        });
    }
});
</script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>