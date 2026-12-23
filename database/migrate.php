<?php
declare(strict_types=1);

/*
 * Aplica as migrations pendentes do TechPath.
 *
 * Uso: php database/migrate.php
 *
 * Cria a tabela `migrations`, lê os arquivos SQL numerados de
 * database/migrations/ em ordem e executa apenas os que ainda não foram
 * registrados. Registrar cada arquivo depois de aplicar permite rodar o
 * script várias vezes sem reaplicar migrations antigas.
 */

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

/** @var PDO $pdo */
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS migrations (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        arquivo VARCHAR(255) NOT NULL,
        aplicada_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_migrations_arquivo (arquivo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$consulta = $pdo->prepare('SELECT arquivo FROM migrations ORDER BY arquivo');
$consulta->execute();

$aplicadas = [];
foreach ($consulta->fetchAll(PDO::FETCH_COLUMN) as $arquivo) {
    $aplicadas[(string) $arquivo] = true;
}

$diretorio = __DIR__ . '/migrations';
$arquivos = glob($diretorio . '/*.sql');

if ($arquivos === false) {
    fwrite(STDERR, "Não foi possível listar as migrations em {$diretorio}.\n");
    exit(1);
}

sort($arquivos, SORT_STRING);

$inserir = $pdo->prepare('INSERT INTO migrations (arquivo) VALUES (:arquivo)');
$quantidade_aplicada = 0;

foreach ($arquivos as $caminho) {
    $arquivo = basename($caminho);

    if (isset($aplicadas[$arquivo])) {
        continue;
    }

    $sql = file_get_contents($caminho);

    if ($sql === false) {
        fwrite(STDERR, "Não foi possível ler a migration {$arquivo}.\n");
        exit(1);
    }

    try {
        $pdo->exec($sql);
        $inserir->execute([':arquivo' => $arquivo]);
        echo "Migration aplicada: {$arquivo}\n";
        $quantidade_aplicada++;
    } catch (Throwable $erro) {
        fwrite(
            STDERR,
            "Erro ao aplicar a migration {$arquivo}: " . $erro->getMessage() . "\n"
        );
        exit(1);
    }
}

if ($quantidade_aplicada === 0) {
    echo "Nenhuma migration pendente.\n";
} else {
    echo "Migrations aplicadas: {$quantidade_aplicada}.\n";
}
