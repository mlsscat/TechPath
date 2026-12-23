<?php
declare(strict_types=1);

/*
 * Conexão única (singleton) com o MariaDB do TechPath.
 *
 * Centraliza a criação do PDO usando as credenciais lidas de
 * includes/config.php: utf8mb4, erros em exceção e busca padrão em
 * array associativo. O wrapper includes/db.php continua expondo $pdo
 * para as páginas que já o utilizam.
 */

require_once __DIR__ . '/../config.php';

class Database
{
    /** @var PDO|null */
    private static $conexao = null;

    private function __construct()
    {
    }

    /**
     * Retorna a instância única de PDO, abrindo a conexão na primeira chamada.
     */
    public static function conexao(): PDO
    {
        if (self::$conexao instanceof PDO) {
            return self::$conexao;
        }

        $dsn = 'mysql:host=' . DB_HOST
            . ';port=' . DB_PORT
            . ';dbname=' . DB_NAME
            . ';charset=utf8mb4';

        try {
            self::$conexao = new PDO(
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

        return self::$conexao;
    }
}
