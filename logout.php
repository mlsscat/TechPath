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

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametros_cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametros_cookie['path'],
        $parametros_cookie['domain'],
        $parametros_cookie['secure'],
        $parametros_cookie['httponly']
    );
}

session_destroy();

header('Location: login.php');
exit;
