<?php

// Las páginas privadas y el encabezado comparten esta configuración de sesión.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('reciclaje_sesion');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Las acciones de los formularios necesitan un token de esta sesión.
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfValido(mixed $valor): bool
{
    return is_string($valor) && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $valor);
}

function adminEnSesion(): bool
{
    return isset($_SESSION['admin_id']);
}

function cerrarSesionAdmin(): void
{
    $_SESSION = [];
    $parametros = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $parametros['path'],
        'secure' => $parametros['secure'],
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_destroy();
}

// Verificamos la cuenta en cada página privada, también si fue desactivada.
function exigirAdministrador(PDO $conexion): array
{
    header('Cache-Control: no-store');

    if (!adminEnSesion()) {
        header('Location: /admin/login.php');
        exit;
    }

    // La sesión privada vence después de 30 minutos sin actividad.
    if (time() - ($_SESSION['ultima_actividad'] ?? 0) > 1800) {
        cerrarSesionAdmin();
        header('Location: /admin/login.php?sesion=expirada');
        exit;
    }

    $consulta = $conexion->prepare(
        'SELECT id, nombre, correo FROM administradores WHERE id = :id AND activo = 1'
    );
    $consulta->execute(['id' => $_SESSION['admin_id']]);
    $admin = $consulta->fetch();

    if ($admin === false) {
        cerrarSesionAdmin();
        header('Location: /admin/login.php');
        exit;
    }

    $_SESSION['ultima_actividad'] = time();
    return $admin;
}
