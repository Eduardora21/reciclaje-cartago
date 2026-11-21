<?php
require_once __DIR__ . '/../../config/autenticacion.php';

$tituloPagina = $tituloPagina ?? 'Reciclaje Cartago';
$rutaActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$esInicio = $rutaActual === '/' || $rutaActual === '/index.php';
$esCatalogo = in_array($rutaActual, ['/puntos-acopio.php', '/punto-acopio.php'], true);
$esBlog = in_array($rutaActual, ['/blog.php', '/articulo.php'], true);
$esContacto = $rutaActual === '/contacto.php';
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

    <!-- Aplicar tema guardado antes del render -->
    <script>
        (function() {
            const temaGuardado = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', temaGuardado);
        })();
    </script>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Navegación principal en verde pegada arriba -->
<header class="navbar navbar-expand-lg sticky-top header-verde-rc" id="headerPrincipal" style="background-color: #157347; background-image: linear-gradient(90deg, #0d4a2e 0%, #157347 100%); color: #ffffff;">
    <div class="container py-1">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white" href="/">
            <img src="/public/img/logo.png" alt="Logo Reciclaje Cartago" width="34" height="34" class="rounded-3 bg-white p-1">
            <span class="fs-5 tracking-tight text-white">Reciclaje<span class="text-warning">Cartago</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2 pt-2 pt-lg-0">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 <?= $esInicio ? 'nav-activa fw-semibold' : '' ?>" href="/">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 <?= $esCatalogo ? 'nav-activa fw-semibold' : '' ?>" href="/puntos-acopio.php">
                        Puntos de Acopio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 <?= $esBlog ? 'nav-activa fw-semibold' : '' ?>" href="/blog.php">
                        Blog Verde
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 <?= $esContacto ? 'nav-activa fw-semibold' : '' ?>" href="/contacto.php">
                        Reportar punto
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <button id="btnModoOscuro" class="btn btn-sm btn-tema-header rounded-pill px-3 d-flex align-items-center gap-1 w-100 justify-content-center" title="Cambiar modo de vista">
                        <i id="iconoTema" class="bi bi-moon-stars"></i> <span class="d-lg-none ms-1">Cambiar tema</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</header>

<main class="flex-grow-1">