<?php

// Iniciamos la sesión antes de enviar HTML para reconocer el acceso de administración.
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

    <!-- Símbolo del proyecto que aparece en la pestaña del navegador. -->
    <link rel="icon" type="image/png" href="/public/img/logo.png">

    <!-- Bootstrap proporciona la distribución y el menú para celulares. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- La versión cambia al guardar el CSS para evitar mostrar estilos anteriores. -->
    <link rel="stylesheet" href="/public/css/styles.css?v=<?= $versionCss ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable position-absolute bg-white p-3" href="#contenido-principal">
        Ir al contenido principal
    </a>

    <!-- Navegación compartida por las páginas del sitio. -->
    <header class="border-bottom bg-white sticky-top">
        <nav class="navbar navbar-expand-lg py-3" aria-label="Navegación principal">
            <div class="container">
                <a class="navbar-brand text-success fw-bold d-flex align-items-center gap-2" href="/">
                    <img src="/public/img/logo.png" alt="" width="44" height="44" style="object-fit: contain;">
                    <span>Reciclaje Cartago</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                        aria-expanded="false" aria-label="Abrir o cerrar el menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link <?= $esInicio ? 'active fw-bold' : '' ?>" href="/"
                               <?= $esInicio ? 'aria-current="page"' : '' ?>>Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $esCatalogo ? 'active fw-bold' : '' ?>" href="/puntos-acopio.php"
                               <?= $rutaActual === '/puntos-acopio.php' ? 'aria-current="page"' : '' ?>>Puntos de acopio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/#como-funciona">Cómo funciona</a>
                        </li>
                        <li class="nav-item mt-2 mt-lg-0">
                            <a class="btn btn-success" href="/#guia-reciclaje">Cómo separar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $esAdministracion ? 'active fw-bold' : '' ?>"
                               href="<?= adminEnSesion() ? '/admin/index.php' : '/admin/login.php' ?>"
                               <?= in_array($rutaActual, ['/admin/index.php', '/admin/login.php'], true) ? 'aria-current="page"' : '' ?>>
                                <?= adminEnSesion() ? 'Panel' : 'Administración' ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Aquí se inserta el contenido particular de cada página. -->
    <main id="contenido-principal" class="flex-grow-1">
