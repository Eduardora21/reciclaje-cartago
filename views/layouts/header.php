<?php

// Cada página puede definir su título antes de cargar el encabezado.
$tituloPagina = $tituloPagina ?? 'Reciclaje Cartago';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Usamos el símbolo del proyecto como icono de la pestaña. -->
    <link rel="icon" type="image/png" href="/public/img/logo.png">

    <!-- Bootstrap proporciona la distribución y el menú para celulares. -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Cargamos los estilos propios después de Bootstrap. -->
    <link rel="stylesheet" href="/public/css/styles.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Permite acceder directamente al contenido usando el teclado. -->
    <a
        class="visually-hidden-focusable position-absolute bg-white p-3"
        href="#contenido-principal"
    >
        Ir al contenido principal
    </a>

    <!-- Encabezado y navegación compartidos por las páginas. -->
    <header class="border-bottom bg-white sticky-top">
        <nav class="navbar navbar-expand-lg py-3" aria-label="Navegación principal">
            <div class="container">

                <!-- El texto identifica el sitio; el símbolo lo acompaña. -->
                <a
                    class="navbar-brand text-success fw-bold d-flex align-items-center gap-2"
                    href="/"
                >
                    <img
                        src="/public/img/logo.png"
                        alt=""
                        width="44"
                        height="44"
                        style="object-fit: contain;"
                    >
                    <span>Reciclaje Cartago</span>
                </a>

                <!-- En pantallas pequeñas, este botón despliega el menú. -->
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal"
                    aria-expanded="false"
                    aria-label="Abrir o cerrar el menú"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Inicio</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/#servicios">
                                Qué podrás hacer
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/#como-funciona">
                                Cómo funciona
                            </a>
                        </li>

                        <li class="nav-item mt-2 mt-lg-0">
                            <a class="btn btn-success" href="/#guia-reciclaje">
                                Cómo separar
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <!-- Aquí se insertará el contenido de cada página. -->
    <main id="contenido-principal" class="flex-grow-1">