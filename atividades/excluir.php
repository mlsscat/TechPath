<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Atividade.php';

/*
 * Exclusão de atividade via POST.
 *
 * A dona é verificada pela trilha: só é possível excluir atividades de uma
 * trilha própria. Trilhas modelo não têm atividades editáveis diretamente.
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
    $_SESSION['flash_erro'] = 'Atividade não encontrada.';
    header('Location: ' . $url_lista);
    exit;
}

try {
    $registro = Atividade::buscar_da_usuaria($id, (int) $_SESSION['user_id']);

    if ($registro === null) {
        $_SESSION['flash_erro'] = 'Atividade não encontrada.';
        header('Location: ' . $url_lista);
        exit;
    }

    $trail_id = (int) $registro['trail_id'];

    Atividade::excluir($id, $trail_id);

    $_SESSION['flash'] = 'Atividade excluída.';

    header(
        'Location: ' . url_base_projeto() .
        '/trilhas/ver.php?id=' . $trail_id
    );
    exit;
} catch (PDOException $erro) {
    error_log('Falha ao excluir atividade: ' . $erro->getMessage());
    $_SESSION['flash_erro'] = 'Não foi possível excluir a atividade. Tente novamente.';
}

header('Location: ' . $url_lista);
exit;
