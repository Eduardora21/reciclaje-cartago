</main>

    <!-- Pie de página compartido, con el año actualizado automáticamente. -->
    <footer class="bg-light border-top py-4 mt-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                <div class="text-center text-md-start text-secondary">
                    <p class="mb-1">
                        &copy; <?= date('Y') ?> Reciclaje Cartago
                    </p>
                    <p class="small mb-0">
                        Proyecto universitario de gestión de reciclaje.
                    </p>
                </div>

                <nav aria-label="Enlaces del pie de página">
                    <a
                        href="/contacto.php"
                        class="btn btn-outline-success btn-sm"
                    >
                        Contacto y sugerencias
                    </a>
                </nav>
            </div>
        </div>
    </footer>

    <!-- Cargamos los componentes interactivos de Bootstrap. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- La versión cambia al editar el archivo para actualizar la caché. -->
    <script src="/public/js/main.js?v=<?= (int) filemtime(__DIR__ . '/../../public/js/main.js') ?>"></script>
</body>
</html>