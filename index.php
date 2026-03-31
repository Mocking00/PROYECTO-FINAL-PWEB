<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getPDO();

$totalLibros = (int)$pdo->query('SELECT COUNT(*) FROM titulos')->fetchColumn();
$totalAutores = (int)$pdo->query('SELECT COUNT(*) FROM autores')->fetchColumn();

$pageTitle = 'Inicio | Libreria Online';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill text-bg-warning mb-3">Catalogo digital</span>
                <h1 class="display-5 fw-bold mb-3">Consulta libros y autores de la libreria online</h1>
                <p class="lead mb-4">Proyecto final construido con PHP, PDO, MySQL, HTML, CSS, JavaScript y Bootstrap, completamente en espanol.</p>
                <p class="mb-4 text-warning fw-semibold">Por Reynaldo Acosta</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="libros.php" class="btn btn-primary btn-lg">Ver libros</a>
                    <a href="autores.php" class="btn btn-outline-light btn-lg">Ver autores</a>
                    <a href="contacto.php" class="btn btn-outline-warning btn-lg">Contactar</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="stats-card p-4">
                    <h2 class="h5 mb-3">Resumen rapido</h2>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light-subtle">
                        <span>Total de libros</span>
                        <strong><?= $totalLibros ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span>Total de autores</span>
                        <strong><?= $totalAutores ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
