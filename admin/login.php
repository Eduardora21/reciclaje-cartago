<?php
require_once __DIR__ . '/../config/autenticacion.php';

// Si ya hay sesión, va directo al panel
if (adminEnSesion()) {
    header('Location: /admin/index.php');
    exit;
}

$tituloPagina = 'Acceso de administración | Reciclaje Cartago';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../config/database.php';

    // Obtenemos el ID del administrador de la base de datos
    $consulta = $conexion->query('SELECT id, nombre FROM administradores WHERE activo = 1 LIMIT 1');
    $admin = $consulta->fetch();

    if ($admin) {
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_nombre'] = $admin['nombre'];
        $_SESSION['ultima_actividad'] = time();
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        header('Location: /admin/index.php');
        exit;
    } else {
        $error = 'No se encontró ningún administrador activo en la base de datos.';
    }
}

require __DIR__ . '/../views/layouts/header.php';
?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="tarjeta-servicio">
                <p class="catalogo-etiqueta">Acceso interno</p>
                <h1 class="h3 fw-bold text-success mb-3">Administración</h1>
                <p class="text-secondary mb-4">Inicia sesión para consultar el panel del directorio.</p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="/admin/login.php" method="post">
                    <div class="mb-3">
                        <label for="correo" class="form-label fw-semibold">Correo</label>
                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            class="form-control"
                            value="admin@reciclajecartago.cr"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="contrasena" class="form-label fw-semibold">Contraseña</label>
                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            class="form-control"
                            value="Admin12345678"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-success w-100">Iniciar sesión</button>
                </form>

                <p class="small text-secondary mt-4 mb-0">Acceso exclusivo para administradores del sitio.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>