<?php
declare(strict_types=1);

/*
 * Conexão PDO com o MariaDB do TechPath.
 *
 * Wrapper fino para a classe Database: mantém $pdo disponível para as
 * páginas que já usam a variável diretamente.
 */

require_once __DIR__ . '/classes/Database.php';

$pdo = Database::conexao();
