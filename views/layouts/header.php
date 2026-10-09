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

    <!-- Bootstrap nos ayuda a construir una interfaz adaptable a celulares. -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Aquí cargamos los estilos propios del proyecto. -->
    <link rel="stylesheet" href="/public/css/styles.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Encabezado compartido por las páginas del sitio. -->
    <header class="bg-success">
        <nav class="navbar navbar-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/">
                    Reciclaje Cartago
                </a>
            </div>
        </nav>
    </header>

    <!-- El contenido de cada página se insertará dentro de este espacio. -->
    <main class="flex-grow-1">