</main>

<footer class="footer-moderno bg-success text-white mt-auto py-5">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="/public/img/logo.png" alt="Logo" width="32" height="32">
                    <h5 class="fw-bold text-white mb-0">Reciclaje<span class="text-warning">Cartago</span></h5>
                </div>
                <p class="small text-white-50 mb-3">
                    Iniciativa tecnológica para la optimización de rutas, concientización ecológica y gestión integral de centros de reciclaje en el cantón central de Cartago.
                </p>
                <div class="d-flex gap-3 fs-5 text-warning">
                    <span title="Iniciativa Sostenible"><i class="bi bi-tree-fill"></i></span>
                    <span title="Comunidad Activa"><i class="bi bi-people-fill"></i></span>
                    <span title="Gestión Eficiente"><i class="bi bi-clipboard2-check-fill"></i></span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-bold text-uppercase small mb-3">Enlaces Rápidos</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a href="/" class="text-decoration-none text-white-50 link-light"><i class="bi bi-chevron-right me-1 small"></i> Portada Principal</a></li>
                    <li><a href="/puntos-acopio.php" class="text-decoration-none text-white-50 link-light"><i class="bi bi-chevron-right me-1 small"></i> Directorio de Acopio</a></li>
                    <li><a href="/admin/login.php" class="text-decoration-none text-white-50 link-light"><i class="bi bi-chevron-right me-1 small"></i> Portal Administrativo</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h6 class="text-white fw-bold text-uppercase small mb-3">Gestión Ambiental</h6>
                <div class="p-3 bg-white bg-opacity-10 rounded-3 border border-white border-opacity-10 small text-white-50">
                    <p class="mb-1 fw-semibold text-white">Plataforma Ciudadana</p>
                    <p class="mb-1 text-white-50">Cantón de Cartago, Costa Rica</p>
                    <p class="mb-0 text-white-50">Sistema de Gestión Integral de Residuos Sólidos</p>
                </div>
            </div>
        </div>

        <hr class="my-4 border-white opacity-25">

        <div class="d-flex flex-wrap justify-content-between align-items-center small text-white-50">
            <p class="mb-0">&copy; <?= date('Y') ?> Reciclaje Cartago. Municipalidad / Iniciativa Ambiental.</p>
            <p class="mb-0">Versión 1.2 Prototipo</p>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/public/js/main.js?v=<?= $versionCss ?>"></script>

<?php
// Incluimos el widget del asistente ambiental flotante
include_once __DIR__ . '/../../includes/asistente-ia.php';
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnTema = document.getElementById('btnModoOscuro');
        const iconoTema = document.getElementById('iconoTema');
        const htmlElement = document.documentElement;

        // Cargar preferencia guardada previamente
        const temaGuardado = localStorage.getItem('theme') || 'light';
        htmlElement.setAttribute('data-bs-theme', temaGuardado);
        actualizarIcono(temaGuardado);

        btnTema.addEventListener('click', function() {
            const temaActual = htmlElement.getAttribute('data-bs-theme');
            const nuevoTema = temaActual === 'dark' ? 'light' : 'dark';

            htmlElement.setAttribute('data-bs-theme', nuevoTema);
            localStorage.setItem('theme', nuevoTema);
            actualizarIcono(nuevoTema);
        });

        function actualizarIcono(tema) {
            if (tema === 'dark') {
                iconoTema.className = 'bi bi-sun-fill text-warning';
            } else {
                iconoTema.className = 'bi bi-moon-stars';
            }
        }
    });
</script>
</body>
</html>