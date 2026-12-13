<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

/*
 * Alternância de status da atividade via POST (pendente ↔ concluída).
 *
 * A dona é verificada pela trilha: só é possível alterar atividades de uma
 * trilha própria. Trilhas modelo não são alteradas diretamente.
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
    $consulta = $pdo->prepare(
        'SELECT a.id, a.trail_id, a.status ' .
        'FROM activities a ' .
        'INNER JOIN trails t ON t.id = a.trail_id ' .
        'WHERE a.id = :id AND t.user_id = :user_id AND t.is_template = 0 ' .
        'LIMIT 1'
    );
    $consulta->execute([
        'id' => $id,
        'user_id' => (int) $_SESSION['user_id'],
    ]);
    $registro = $consulta->fetch();

    if ($registro === false) {
        $_SESSION['flash_erro'] = 'Atividade não encontrada.';
        header('Location: ' . $url_lista);
        exit;
    }

    $trail_id = (int) $registro['trail_id'];
    $concluida = $registro['status'] === 'concluida';
    $novo_status = $concluida ? 'pendente' : 'concluida';

    $atualizar = $pdo->prepare(
        'UPDATE activities SET status = :novo ' .
        'WHERE id = :id AND trail_id = :trail_id'
    );
    $atualizar->execute([
        'novo' => $novo_status,
        'id' => $id,
        'trail_id' => $trail_id,
    ]);

    $_SESSION['flash'] = $concluida
        ? 'Atividade reaberta.'
        : 'Atividade concluída!';

    header(
        'Location: ' . url_base_projeto() .
        '/trilhas/ver.php?id=' . $trail_id
    );
    exit;
} catch (PDOException $erro) {
    error_log('Falha ao alternar status da atividade: ' . $erro->getMessage());
    $_SESSION['flash_erro'] = 'Não foi possível atualizar a atividade. Tente novamente.';
}

header('Location: ' . $url_lista);
exit;
