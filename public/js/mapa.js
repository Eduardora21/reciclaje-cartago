document.addEventListener('DOMContentLoaded', function () {
    const datosPuntos = Array.isArray(window.RC_PUNTOS_MAPA) ? window.RC_PUNTOS_MAPA : [];
    const bolitas = document.querySelectorAll('.bolita-centro-mapa');
    if (!datosPuntos.length || !bolitas.length) return;

    const elTipo = document.getElementById('mapaTipoBadge');
    const elDistrito = document.getElementById('mapaDistrito');
    const elNombre = document.getElementById('mapaNombre');
    const elDireccion = document.getElementById('mapaDireccion');
    const elHorario = document.getElementById('mapaHorario');
    const elMateriales = document.getElementById('mapaMateriales');
    const elEnlace = document.getElementById('mapaEnlaceFicha');

    function seleccionarPuntoMapa(idx) {
        const p = datosPuntos[idx];
        if (!p) return;

        bolitas.forEach(function (b, i) {
            b.classList.toggle('activa', i === idx);
        });

        const esCampana = p.tipo === 'campana_mensual';
        if (elTipo) {
            elTipo.textContent = esCampana ? 'Campaña Mensual' : 'Centro Fijo';
            elTipo.className = esCampana
                ? 'badge rounded-pill px-3 py-1 small bg-warning bg-opacity-15 text-warning-emphasis border border-warning border-opacity-25'
                : 'badge rounded-pill px-3 py-1 small bg-success bg-opacity-10 text-success border border-success border-opacity-25';
        }

        if (elDistrito) {
            elDistrito.textContent = p.distrito || 'Cantón Central';
        }
        if (elNombre) {
            elNombre.textContent = p.nombre;
        }
        if (elDireccion) {
            elDireccion.innerHTML = '<i class="bi bi-geo-alt-fill text-danger me-1"></i>' + p.direccion;
        }
        if (elHorario) {
            elHorario.innerHTML = '<i class="bi bi-clock-fill text-success me-1"></i><strong>Horario:</strong> ' + p.horario;
        }
        if (elEnlace) {
            elEnlace.href = '/punto-acopio.php?id=' + p.id;
        }

        if (elMateriales) {
            elMateriales.innerHTML = '';
            if (Array.isArray(p.materiales) && p.materiales.length) {
                p.materiales.forEach(function (mat) {
                    const span = document.createElement('span');
                    span.className = 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1';
                    span.style.fontSize = '0.75rem';
                    span.textContent = mat;
                    elMateriales.appendChild(span);
                });
            } else {
                const span = document.createElement('span');
                span.className = 'small text-secondary';
                span.textContent = 'Consultar recepción';
                elMateriales.appendChild(span);
            }
        }
    }

    bolitas.forEach(function (bolita) {
        const idx = parseInt(bolita.getAttribute('data-punto-idx'), 10);
        bolita.addEventListener('click', function () {
            seleccionarPuntoMapa(idx);
        });
        bolita.addEventListener('mouseenter', function () {
            seleccionarPuntoMapa(idx);
        });
        bolita.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                seleccionarPuntoMapa(idx);
            }
        });
    });
});