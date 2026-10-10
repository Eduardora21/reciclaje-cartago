<?php
require_once __DIR__ . '/../config/autenticacion.php';
header('Cache-Control: no-store');

if (adminEnSesion()) {
    header('Location: /admin/index.php');
    exit;
}

$tituloPagina = 'Acceso de administración | Reciclaje Cartago';
$error = '';
$correo = '';
$metodo = $_SERVER['REQUEST_METHOD'];

if (!in_array($metodo, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Método no permitido.');
}

if ($metodo === 'POST') {
    $correo = is_string($_POST['correo'] ?? null)
        ? strtolower(trim($_POST['correo'])) : '';
    $contrasena = is_string($_POST['contrasena'] ?? null)
        ? $_POST['contrasena'] : '';

    if (!csrfValido($_POST['csrf'] ?? null)) {
        http_response_code(400);
        $error = 'La solicitud venció. Recarga la página e intenta nuevamente.';
    } elseif (($_SESSION['login_bloqueado_hasta'] ?? 0) > time()) {
        http_response_code(429);
        $error = 'Se alcanzó el límite de intentos de esta sesión. Espera cinco minutos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)
        || strlen($correo) > 150 || $contrasena === '' || strlen($contrasena) > 72) {
        $error = 'Revisa el correo y la contraseña.';
    } else {
        try {
            require __DIR__ . '/../config/database.php';
            $consulta = $conexion->prepare(
                'SELECT id, contrasena_hash FROM administradores
                 WHERE correo = :correo AND activo = 1'
            );
            $consulta->execute(['correo' => $correo]);
            $admin = $consulta->fetch();

            // Un hash de respaldo evita omitir la comprobación si el correo no existe.
            $hash = $admin !== false
                ? $admin['contrasena_hash']
                : '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi';
            $coincide = password_verify($contrasena, $hash);

            if ($admin !== false && $coincide) {
                session_regenerate_id(true);
                $_SESSION = [
                    'admin_id' => (int) $admin['id'],
                    'ultima_actividad' => time(),
                    'csrf' => bin2hex(random_bytes(32)),
                ];
                header('Location: /admin/index.php');
                exit;
            }

            $_SESSION['login_intentos'] = ($_SESSION['login_intentos'] ?? 0) + 1;
            if ($_SESSION['login_intentos'] >= 5) {
                $_SESSION['login_bloqueado_hasta'] = time() + 300;
                $_SESSION['login_intentos'] = 0;
            }
            $error = 'El correo o la contraseña no son correctos.';
        } catch (PDOException $excepcion) {
            error_log($excepcion->getMessage());
            http_response_code(503);
            $error = 'No pudimos iniciar sesión. Intenta nuevamente más tarde.';
        }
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
                <?php if (($_GET['sesion'] ?? '') === 'expirada'): ?>
                    <div class="alert alert-info" role="status">Tu sesión venció por inactividad. Inicia sesión nuevamente.</div>
                <?php endif; ?>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form action="/admin/login.php" method="post">
                    <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                    <div class="mb-3">
                        <label for="correo" class="form-label fw-semibold">Correo</label>
                        <input type="email" id="correo" name="correo" class="form-control"
                               maxlength="150" autocomplete="username" required
                               value="<?= htmlspecialchars($correo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="form-label fw-semibold">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena" class="form-control"
                               autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Iniciar sesión</button>
                </form>
                <p class="small text-secondary mt-4 mb-0">Acceso exclusivo para administradores del sitio.</p>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
