<?php
declare(strict_types=1);

if (!isset($pageTitle)) {
    $pageTitle = 'Libreria Online';
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Literata:opsz,wght@7..72,400;7..72,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark nav-glass">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Libreria Online</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Mostrar navegacion">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'libros.php' ? 'active' : '' ?>" href="libros.php">Libros</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'autores.php' ? 'active' : '' ?>" href="autores.php">Autores</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'contacto.php' ? 'active' : '' ?>" href="contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="pb-5">
