<?php
declare(strict_types=1);

/*
 * Encerra a sessão da usuária.
 *
 * Só aceita POST: um acesso GET (por exemplo, link antigo ou digitado
 * direto na barra de endereços) apenas devolve a pessoa para o login.
 */

require __DIR__ . '/includes/auth.php';

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

if (!csrf_validar()) {
    header('Location: login.php');
    exit;
}

Usuario::sair();

header('Location: login.php');
exit;
