<?php
require_once __DIR__ . '/../../config/autenticacion.php';

$tituloPagina = $tituloPagina ?? 'Reciclaje Cartago';
$rutaActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$esInicio = $rutaActual === '/' || $rutaActual === '/index.php';
$esCatalogo = in_array($rutaActual, ['/puntos-acopio.php', '/punto-acopio.php'], true);
$esAdministracion = str_starts_with($rutaActual ?? '', '/admin/');
$versionCss = (int) filemtime(__DIR__ . '/../../public/css/styles.css');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

    <link rel="icon" type="image/png" href="/public/img/logo.png">

    <!-- Bootstrap 5 CSS y Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="/public/css/styles.css?v=<?= $versionCss ?>">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Barra institucional superior -->
<div class="barra-institucional py-1 bg-dark text-white-50 small border-bottom border-secondary border-opacity-25">
    <div class="container d-flex justify-content-between align-items-center">
        <span><i class="bi bi-geo-alt-fill text-success me-1"></i> Cantón de Cartago, Costa Rica</span>
        <span>Plataforma Ciudadana de Gestión Ambiental</span>
    </div>
</div>

<!-- Navegación principal -->
<header class="navbar navbar-expand-lg navbar-white bg-white shadow-sm sticky-top border-bottom">
    <div class="container py-1">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-success" href="/">
            <img src="/public/img/logo.png" alt="Logo Reciclaje Cartago" width="36" height="36" class="rounded">
            <span class="fs-5 tracking-tight text-dark">Reciclaje<span class="text-success">Cartago</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $esInicio ? 'active fw-semibold text-success' : 'text-secondary' ?>" href="/">
                        <i class="bi bi-house-door me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $esCatalogo ? 'active fw-semibold text-success' : 'text-secondary' ?>" href="/puntos-acopio.php">
                        <i class="bi bi-recycle me-1"></i> Puntos de Acopio
                    </a>
                </li>

                <?php if (adminEnSesion()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $esAdministracion ? 'active fw-semibold text-success' : 'text-secondary' ?>" href="/admin/index.php">
                            <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <form action="/admin/logout.php" method="post" class="d-inline">
                            <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                <i class="bi bi-box-arrow-right me-1"></i> Salir
                            </button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-sm btn-success px-3 rounded-pill text-white fw-semibold" href="/admin/login.php">
                            <i class="bi bi-shield-lock me-1"></i> Acceso Funcionario
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>

<main class="flex-grow-1">