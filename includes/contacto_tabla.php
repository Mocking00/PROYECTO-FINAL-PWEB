<?php
declare(strict_types=1);

function crearTablaContactoSiNoExiste(PDO $pdo): void
{
    $sql = "
        CREATE TABLE IF NOT EXISTS contacto (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            correo VARCHAR(120) NOT NULL,
            nombre VARCHAR(120) NOT NULL,
            asunto VARCHAR(150) NOT NULL,
            comentario TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";

    $pdo->exec($sql);
}
