<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getPDO();
$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $sql = '
        SELECT
            t.id_titulo,
            t.titulo,
            t.tipo,
            t.precio,
            t.fecha_pub,
            GROUP_CONCAT(CONCAT(TRIM(a.nombre), " ", TRIM(a.apellido)) SEPARATOR ", ") AS autores
        FROM titulos t
        LEFT JOIN titulo_autor ta ON ta.id_titulo = t.id_titulo
        LEFT JOIN autores a
            ON a.id_autor = ta.id_autor
            OR ta.id_autor LIKE CONCAT(a.id_autor, "%")
            OR a.id_autor LIKE CONCAT(ta.id_autor, "%")
        WHERE t.titulo LIKE :buscar_titulo OR a.nombre LIKE :buscar_nombre OR a.apellido LIKE :buscar_apellido
        GROUP BY t.id_titulo, t.titulo, t.tipo, t.precio, t.fecha_pub
        ORDER BY t.titulo ASC
    ';
    $stmt = $pdo->prepare($sql);
    $termino = '%' . $buscar . '%';
    $stmt->execute([
        'buscar_titulo' => $termino,
        'buscar_nombre' => $termino,
        'buscar_apellido' => $termino,
    ]);
    $libros = $stmt->fetchAll();
} else {
    $sql = '
        SELECT
            t.id_titulo,
            t.titulo,
            t.tipo,
            t.precio,
            t.fecha_pub,
            GROUP_CONCAT(CONCAT(TRIM(a.nombre), " ", TRIM(a.apellido)) SEPARATOR ", ") AS autores
        FROM titulos t
        LEFT JOIN titulo_autor ta ON ta.id_titulo = t.id_titulo
        LEFT JOIN autores a
            ON a.id_autor = ta.id_autor
            OR ta.id_autor LIKE CONCAT(a.id_autor, "%")
            OR a.id_autor LIKE CONCAT(ta.id_autor, "%")
        GROUP BY t.id_titulo, t.titulo, t.tipo, t.precio, t.fecha_pub
        ORDER BY t.titulo ASC
    ';
    $libros = $pdo->query($sql)->fetchAll();
}

$totalResultados = count($libros);
$pageTitle = 'Libros | Libreria Online';

require_once __DIR__ . '/includes/header.php';
?>

<section class="container py-5 reveal">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="mb-1">Listado de libros</h1>
            <p class="text-secondary mb-0">Resultados encontrados: <?= $totalResultados ?></p>
        </div>
        <form method="get" class="d-flex gap-2 w-100 w-lg-auto">
            <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>" class="form-control" placeholder="Buscar por titulo o autor">
            <button class="btn btn-warning" type="submit">Buscar</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Tipo</th>
                    <th>Precio</th>
                    <th>Publicacion</th>
                    <th>Autores</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($totalResultados === 0): ?>
                <tr><td colspan="6" class="text-center py-4">No se encontraron libros para tu busqueda.</td></tr>
            <?php else: ?>
                <?php foreach ($libros as $libro): ?>
                <tr>
                    <td><?= htmlspecialchars($libro['id_titulo']) ?></td>
                    <td><?= htmlspecialchars($libro['titulo']) ?></td>
                    <td><?= htmlspecialchars($libro['tipo']) ?></td>
                    <td><?= $libro['precio'] !== null ? '$' . number_format((float)$libro['precio'], 2) : 'N/D' ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($libro['fecha_pub']))) ?></td>
                    <td><?= htmlspecialchars($libro['autores'] ?? 'Sin autor asignado') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
