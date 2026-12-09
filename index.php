<?php
declare(strict_types=1);

/*
 * Entrada do projeto: manda a usuária logada para o painel e a visitante
 * para o login. A decisão fica centralizada em includes/auth.php.
 */

require __DIR__ . '/includes/auth.php';

if (usuaria_logada()) {
    header('Location: painel.php');
} else {
    header('Location: login.php');
}

exit;
