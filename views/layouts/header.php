<?php
require_once __DIR__ . '/../../config/autenticacion.php';

$tituloPagina = $tituloPagina ?? 'Reciclaje Cartago';
$rutaActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$esInicio = $rutaActual === '/' || $rutaActual === '/index.php';
$esCatalogo = in_array($rutaActual, ['/puntos-acopio.php', '/punto-acopio.php'], true);
$esBlog = in_array($rutaActual, ['/blog.php', '/articulo.php'], true);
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

    <!-- Script crítico para aplicar el tema de inmediato -->
    <script>
        (function() {
            const temaGuardado = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', temaGuardado);
        })();
    </script>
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
<header class="navbar navbar-expand-lg shadow-sm sticky-top border-bottom bg-body" id="headerPrincipal">
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.getElementById('headerPrincipal').setAttribute('data-bs-theme', 'dark');
        }
    </script>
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
                <li class="nav-item">
                    <a class="nav-link <?= $esBlog ? 'active fw-semibold text-success' : 'text-secondary' ?>" href="/blog.php">
                        <i class="bi bi-journal-richtext me-1"></i> Blog Verde
                    </a>
                </li>
                <!-- Botón Interruptor Modo Oscuro / Claro -->
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <button id="btnModoOscuro" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-flex align-items-center gap-1 w-100 justify-content-center" title="Cambiar modo de vista">
                        <i id="iconoTema" class="bi bi-moon-stars"></i> <span class="d-lg-none ms-1">Tema Oscuro</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</header>

<main class="flex-grow-1">