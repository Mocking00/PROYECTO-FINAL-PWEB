<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/contacto_tabla.php';

$pdo = getPDO();
crearTablaContactoSiNoExiste($pdo);

$errores = [];
$exito = false;

$correo = trim($_POST['correo'] ?? '');
$nombre = trim($_POST['nombre'] ?? '');
$asunto = trim($_POST['asunto'] ?? '');
$comentario = trim($_POST['comentario'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Debes ingresar un correo valido.';
    }

    if ($nombre === '' || strlen($nombre) < 3) {
        $errores[] = 'El nombre es obligatorio y debe tener al menos 3 caracteres.';
    }

    if ($asunto === '') {
        $errores[] = 'El asunto es obligatorio.';
    }

    if ($comentario === '' || strlen($comentario) < 10) {
        $errores[] = 'El comentario debe tener al menos 10 caracteres.';
    }

    if (count($errores) === 0) {
        $stmt = $pdo->prepare('INSERT INTO contacto (correo, nombre, asunto, comentario) VALUES (:correo, :nombre, :asunto, :comentario)');

        $stmt->execute([
            'correo' => $correo,
            'nombre' => $nombre,
            'asunto' => $asunto,
            'comentario' => $comentario,
        ]);

        $exito = true;
        $correo = '';
        $nombre = '';
        $asunto = '';
        $comentario = '';
    }
}

$pageTitle = 'Contacto | Libreria Online';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container py-5 reveal">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-dark text-light border-warning-subtle shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h2 mb-3">Formulario de contacto</h1>
                    <p class="text-secondary">Completa el formulario y almacenaremos tu mensaje en la tabla <strong>contacto</strong> usando PDO.</p>

                    <?php if ($exito): ?>
                        <div class="alert alert-success">Mensaje enviado correctamente. Gracias por contactarnos.</div>
                    <?php endif; ?>

                    <?php if (count($errores) > 0): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" id="formContacto" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="correo" class="form-label">Correo</label>
                                <input type="email" class="form-control" id="correo" name="correo" required value="<?= htmlspecialchars($correo) ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre) ?>">
                            </div>
                            <div class="col-12">
                                <label for="asunto" class="form-label">Asunto</label>
                                <input type="text" class="form-control" id="asunto" name="asunto" required value="<?= htmlspecialchars($asunto) ?>">
                            </div>
                            <div class="col-12">
                                <label for="comentario" class="form-label">Comentario</label>
                                <textarea class="form-control" id="comentario" name="comentario" rows="5" required><?= htmlspecialchars($comentario) ?></textarea>
                                <div class="small text-secondary mt-1"><span id="contadorComentario">0</span>/500 caracteres</div>
                            </div>
                        </div>

                        <div class="mt-4 d-grid d-sm-flex gap-2">
                            <button type="submit" class="btn btn-warning px-4">Enviar mensaje</button>
                            <a href="index.php" class="btn btn-outline-light">Volver al inicio</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
