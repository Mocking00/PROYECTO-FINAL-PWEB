<?php
declare(strict_types=1);

function getPDO(): PDO
{
    // Si se ejecuta en localhost usa XAMPP; en hosting usa credenciales remotas.
    $serverName = $_SERVER['SERVER_NAME'] ?? '';
    $isLocal = in_array($serverName, ['localhost', '127.0.0.1', '::1'], true);

    if ($isLocal) {
        $host = getenv('DB_HOST_LOCAL') ?: '127.0.0.1';
        $db = getenv('DB_NAME_LOCAL') ?: 'dblibreria';
        $user = getenv('DB_USER_LOCAL') ?: 'root';
        $pass = getenv('DB_PASS_LOCAL') ?: '';
        $port = getenv('DB_PORT_LOCAL') ?: '3306';
    } else {
        $host = getenv('DB_HOST') ?: 'sql103.infinityfree.com';
        $db = getenv('DB_NAME') ?: 'if0_41546753_dblibreria';
        $user = getenv('DB_USER') ?: 'if0_41546753';
        $pass = getenv('DB_PASS') ?: 'cuXXuwo1sfvwZ';
        $port = getenv('DB_PORT') ?: '3306';
    }

    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        exit('No se pudo conectar con la base de datos. Verifica host, DB_NAME, DB_USER y DB_PASS en config/database.php e InfinityFree.');
    }
}
