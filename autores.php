<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getPDO();
$buscar = trim($_GET['buscar'] ?? '');

$sql = '
    SELECT
        a.id_autor,
        TRIM(a.nombre) AS nombre,
        TRIM(a.apellido) AS apellido,
        a.ciudad,
        a.pais,
        COUNT(DISTINCT ta.id_titulo) AS total_libros
    FROM autores a
    LEFT JOIN titulo_autor ta
        ON ta.id_autor = a.id_autor
        OR ta.id_autor LIKE CONCAT(a.id_autor, "%")
        OR a.id_autor LIKE CONCAT(ta.id_autor, "%")
';

$params = [];

if ($buscar !== '') {
    $sql .= ' WHERE a.nombre LIKE :buscar_nombre OR a.apellido LIKE :buscar_apellido OR a.ciudad LIKE :buscar_ciudad ';
    $termino = '%' . $buscar . '%';
    $params['buscar_nombre'] = $termino;
    $params['buscar_apellido'] = $termino;
    $params['buscar_ciudad'] = $termino;
}

$sql .= ' GROUP BY a.id_autor, a.nombre, a.apellido, a.ciudad, a.pais ORDER BY a.apellido, a.nombre ';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$autores = $stmt->fetchAll();
$totalAutores = sizeof($autores);

$pageTitle = 'Autores | Libreria Online';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container py-5 reveal">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="mb-1">Listado de autores</h1>
            <p class="text-secondary mb-0">Autores encontrados: <?= $totalAutores ?></p>
        </div>
        <form method="get" class="d-flex gap-2 w-100 w-lg-auto">
            <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>" class="form-control" placeholder="Buscar por nombre, apellido o ciudad">
            <button class="btn btn-warning" type="submit">Buscar</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>ID Autor</th>
                    <th>Nombre completo</th>
                    <th>Ciudad</th>
                    <th>Pais</th>
                    <th>Cantidad de libros</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($totalAutores === 0): ?>
                <tr><td colspan="5" class="text-center py-4">No se encontraron autores para tu busqueda.</td></tr>
            <?php else: ?>
                <?php foreach ($autores as $autor): ?>
                <tr>
                    <td><?= htmlspecialchars($autor['id_autor']) ?></td>
                    <td><?= htmlspecialchars($autor['nombre'] . ' ' . $autor['apellido']) ?></td>
                    <td><?= htmlspecialchars($autor['ciudad']) ?></td>
                    <td><?= htmlspecialchars($autor['pais']) ?></td>
                    <td><?= (int)$autor['total_libros'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
