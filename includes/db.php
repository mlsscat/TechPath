<?php
declare(strict_types=1);

/*
 * Conexão PDO com o MariaDB do TechPath.
 *
 * Requer includes/config.php, que lê as credenciais do .env. Usa
 * utf8mb4, erros em exceção e busca padrão em array associativo.
 * A conexão fica disponível em $pdo.
 */

require_once __DIR__ . '/config.php';

$dsn = 'mysql:host=' . DB_HOST
    . ';port=' . DB_PORT
    . ';dbname=' . DB_NAME
    . ';charset=utf8mb4';

try {
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $erro) {
    error_log(
        'Falha na conexão com o banco de dados: ' . $erro->getMessage()
    );

    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados. Tente novamente mais tarde.');
}

unset($dsn);
