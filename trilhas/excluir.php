<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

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
    $consulta = $pdo->prepare(
        'SELECT id FROM trails ' .
        'WHERE id = :id AND user_id = :user_id AND is_template = 0 ' .
        'LIMIT 1'
    );
    $consulta->execute([
        'id' => $id,
        'user_id' => (int) $_SESSION['user_id'],
    ]);

    if ($consulta->fetchColumn() === false) {
        $_SESSION['flash_erro'] = 'Trilha não encontrada.';
        header('Location: ' . $url_lista);
        exit;
    }

    $excluir = $pdo->prepare(
        'DELETE FROM trails WHERE id = :id AND user_id = :user_id'
    );
    $excluir->execute([
        'id' => $id,
        'user_id' => (int) $_SESSION['user_id'],
    ]);

    $_SESSION['flash'] = 'Trilha excluída.';
} catch (PDOException $erro) {
    error_log('Falha ao excluir trilha: ' . $erro->getMessage());
    $_SESSION['flash_erro'] = 'Não foi possível excluir a trilha. Tente novamente.';
}

header('Location: ' . $url_lista);
exit;
