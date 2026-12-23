<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Trilha.php';

/*
 * Exclusão de trilha via POST.
 *
 * Só a dona pode excluir a trilha, e trilhas modelo não são excluíveis.
 * As atividades são removidas em cascata pela FK de activities.trail_id.
 */

$url_lista = url_base_projeto() . '/trilhas/index.php';

if (
    !isset($_SERVER['REQUEST_METHOD'])
    || $_SERVER['REQUEST_METHOD'] !== 'POST'
) {
    header('Location: ' . $url_lista);
    exit;
}

if (!csrf_validar()) {
    $_SESSION['flash_erro'] = 'Sessão expirada.';
    header('Location: ' . $url_lista);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    $_SESSION['flash_erro'] = 'Trilha não encontrada.';
    header('Location: ' . $url_lista);
    exit;
}

try {
    if (!Trilha::pertence_usuaria($id, (int) $_SESSION['user_id'])) {
        $_SESSION['flash_erro'] = 'Trilha não encontrada.';
        header('Location: ' . $url_lista);
        exit;
    }

    Trilha::excluir($id, (int) $_SESSION['user_id']);

    $_SESSION['flash'] = 'Trilha excluída.';
} catch (PDOException $erro) {
    error_log('Falha ao excluir trilha: ' . $erro->getMessage());
    $_SESSION['flash_erro'] = 'Não foi possível excluir a trilha. Tente novamente.';
}

header('Location: ' . $url_lista);
exit;
