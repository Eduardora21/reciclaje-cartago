/*
 * Funcionalidades compartidas del sitio.
 * Cada apartado se activa solo si sus elementos están en la página.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-contacto');

    // Las otras páginas pueden cargar este archivo sin tener el formulario.
    if (!formulario) {
        return;
    }

    const destinatario = 'ramirezreynosae@gmail.com';

    const nombre = document.getElementById('contacto-nombre');
    const correo = document.getElementById('contacto-correo');
    const motivo = document.getElementById('contacto-motivo');
    const mensaje = document.getElementById('contacto-mensaje');

    const contador = document.getElementById('contacto-contador');
    const estado = document.getElementById('contacto-estado');
    const botonCopiar = document.getElementById('copiar-mensaje');
    const copiaManual = document.getElementById('contacto-copia-manual');
    const textoCopia = document.getElementById('contacto-texto-copia');

    // Comprobamos también que los campos no contengan únicamente espacios.
    function actualizarValidacion() {
        nombre.setCustomValidity(
            nombre.value.trim() === ''
                ? 'Escribe tu nombre.'
                : ''
        );

        mensaje.setCustomValidity(
            mensaje.value.trim().length < 10
                ? 'Escribe un mensaje de al menos 10 caracteres.'
                : ''
        );
    }

    function validarFormulario() {
        actualizarValidacion();
        return formulario.reportValidity();
    }

    // El contenido se genera como texto, sin insertar HTML del usuario.
    function prepararContenido() {
        const asunto = `Reciclaje Cartago | ${motivo.value}`;

        const cuerpo = [
            'Contacto y sugerencias — Reciclaje Cartago',
            '',
            `Nombre: ${nombre.value.trim()}`,
            `Correo de contacto: ${correo.value.trim()}`,
            `Motivo: ${motivo.value}`,
            '',
            'Mensaje:',
            mensaje.value.trim()
        ].join('\n');

        return { asunto, cuerpo };
    }

    formulario.addEventListener('input', () => {
        actualizarValidacion();
        contador.textContent = `${mensaje.value.length} / 1500`;

        // Si se editan los datos, descartamos la vista previa anterior.
        estado.textContent = '';
        copiaManual.hidden = true;
        textoCopia.value = '';
    });

    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();

        if (!validarFormulario()) {
            return;
        }

        const { asunto, cuerpo } = prepararContenido();

        // Codificamos los datos para conservar tildes, espacios y saltos de línea.
        const enlace = `mailto:${destinatario}`
            + `?subject=${encodeURIComponent(asunto)}`
            + `&body=${encodeURIComponent(cuerpo)}`;

        estado.textContent =
            'Se solicitó abrir un borrador en tu aplicación de correo. '
            + 'El mensaje aún no se ha enviado. '
            + 'Si no se abre, utiliza “Copiar mensaje”.';

        // El navegador entrega este enlace a la aplicación de correo configurada.
        window.location.href = enlace;
    });

    botonCopiar.addEventListener('click', async () => {
        if (!validarFormulario()) {
            return;
        }

        const { asunto, cuerpo } = prepararContenido();

        const contenido = [
            `Para: ${destinatario}`,
            `Asunto: ${asunto}`,
            '',
            cuerpo
        ].join('\n');

        try {
            await navigator.clipboard.writeText(contenido);

            copiaManual.hidden = true;
            estado.textContent =
                'Mensaje copiado. Pégalo en un correo nuevo, '
                + 'revisa el destinatario y el asunto antes de enviarlo.';
        } catch {
            // Si el navegador bloquea el portapapeles, ofrecemos copia manual.
            textoCopia.value = contenido;
            copiaManual.hidden = false;
            textoCopia.focus();
            textoCopia.select();

            estado.textContent =
                'No se pudo copiar automáticamente. '
                + 'Seleccionamos el texto para que puedas copiarlo manualmente.';
        }
    });

    actualizarValidacion();
    contador.textContent = `${mensaje.value.length} / 1500`;
});