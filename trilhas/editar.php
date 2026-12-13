<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

/*
 * T9 — Editar trilha (DESIGN.md §7.1/§7.2, NAVEGACAO.md §4).
 *
 * Só a dona pode editar a trilha (trilhas modelo não são editáveis).
 * Processa o POST, valida os campos no servidor, atualiza o banco e
 * redireciona para o detalhe com flash. Em caso de erro, repopula o
 * formulário com os valores enviados.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$trilha = null;
$areas = [];
$erros = [];
$erro_carregar = '';

$titulo_trilha = '';
$descricao = '';
$area_id = null;

if ($id === false || $id === null || $id <= 0) {
    http_response_code(404);
} else {
    try {
        $consulta = $pdo->prepare(
            'SELECT id, titulo, descricao, area_id, is_template ' .
            'FROM trails ' .
            'WHERE id = :id AND user_id = :user_id AND is_template = 0 ' .
            'LIMIT 1'
        );
        $consulta->execute([
            'id' => $id,
            'user_id' => (int) $_SESSION['user_id'],
        ]);
        $registro = $consulta->fetch();

        if ($registro === false) {
            http_response_code(404);
        } else {
            $trilha = $registro;
            $titulo_trilha = (string) $trilha['titulo'];
            $descricao = (string) $trilha['descricao'];
            $area_id = $trilha['area_id'] !== null
                ? (int) $trilha['area_id']
                : null;

            $consulta = $pdo->prepare('SELECT id, nome FROM areas ORDER BY nome');
            $consulta->execute();
            $areas = $consulta->fetchAll();
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar trilha para edição: ' . $erro->getMessage());
        http_response_code(500);
        $erro_carregar = 'Não foi possível carregar a trilha. Tente novamente.';
    }
}

if (
    $erro_carregar === ''
    && $trilha !== null
    && isset($_SERVER['REQUEST_METHOD'])
    && $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $titulo_trilha = isset($_POST['titulo']) ? trim((string) $_POST['titulo']) : '';
    $descricao = isset($_POST['descricao']) ? trim((string) $_POST['descricao']) : '';
    $area_post = isset($_POST['area_id']) ? trim((string) $_POST['area_id']) : '';

    $area_id = null;

    if ($area_post !== '') {
        $area_post_id = filter_var($area_post, FILTER_VALIDATE_INT);

        if ($area_post_id !== false && $area_post_id > 0) {
            $area_id = (int) $area_post_id;
        }
    }

    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        if ($titulo_trilha === '') {
            $erros['titulo'] = 'Informe o título da trilha.';
        } elseif (
            mb_strlen($titulo_trilha, 'UTF-8') < 3 ||
            mb_strlen($titulo_trilha, 'UTF-8') > 100
        ) {
            $erros['titulo'] = 'O título precisa ter entre 3 e 100 caracteres.';
        }

        if (mb_strlen($descricao, 'UTF-8') > 500) {
            $erros['descricao'] = 'A descrição deve ter no máximo 500 caracteres.';
        }

        if ($area_post !== '' && $area_id === null) {
            $erros['area_id'] = 'Selecione uma área válida.';
        }

        if ($area_id !== null && !isset($erros['area_id'])) {
            try {
                $consulta = $pdo->prepare(
                    'SELECT 1 FROM areas WHERE id = :id LIMIT 1'
                );
                $consulta->execute(['id' => $area_id]);

                if ($consulta->fetchColumn() === false) {
                    $erros['area_id'] = 'A área selecionada não existe.';
                    $area_id = null;
                }
            } catch (PDOException $erro) {
                error_log('Falha ao validar área: ' . $erro->getMessage());
                $erros['area_id'] = 'Não foi possível validar a área. Tente novamente.';
                $area_id = null;
            }
        }

        if (count($erros) === 0) {
            try {
                $atualizar = $pdo->prepare(
                    'UPDATE trails SET titulo = :titulo, descricao = :descricao, ' .
                    'area_id = :area_id, atualizado_em = CURRENT_TIMESTAMP ' .
                    'WHERE id = :id AND user_id = :user_id'
                );
                $atualizar->execute([
                    'titulo' => $titulo_trilha,
                    'descricao' => $descricao,
                    'area_id' => $area_id,
                    'id' => $id,
                    'user_id' => (int) $_SESSION['user_id'],
                ]);

                $_SESSION['flash'] = 'Trilha atualizada!';

                header(
                    'Location: ' . url_base_projeto() .
                    '/trilhas/ver.php?id=' . (int) $id
                );
                exit;
            } catch (PDOException $erro) {
                error_log('Falha ao atualizar trilha: ' . $erro->getMessage());
                $erros['geral'] = 'Não foi possível atualizar a trilha. Tente novamente.';
            }
        }
    }
}

$titulo_pagina = 'Editar trilha';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <a class="voltar" href="<?php echo e($trilha !== null ? $url('trilhas/ver.php?id=' . (int) $trilha['id']) : $url('trilhas/index.php')); ?>">← <?php echo $trilha !== null ? 'Voltar para a trilha' : 'Trilhas'; ?></a>

    <?php if ($erro_carregar !== ''): ?>
        <div class="alerta alerta--erro" role="alert">
            <?php echo e($erro_carregar); ?>
        </div>
    <?php elseif ($trilha === null): ?>
        <h1 id="titulo-pagina">Trilha não encontrada</h1>
        <p>Esta trilha não existe ou você não tem permissão para editá-la.</p>
        <p><a class="btn btn--secundario" href="<?php echo e($url('trilhas/index.php')); ?>">Voltar para trilhas</a></p>
    <?php else: ?>
        <div class="formulario-trilha">
            <header class="formulario-trilha__cabecalho">
                <h1 id="titulo-pagina">Editar trilha</h1>
                <p class="formulario-trilha__obrigatorio">* obrigatório</p>
            </header>

            <form
                class="formulario needs-validation"
                action="editar.php?id=<?php echo (int) $trilha['id']; ?>"
                method="post"
                aria-labelledby="titulo-pagina"
                novalidate
            >
                <?php echo csrf_campo(); ?>

                <?php if (count($erros) > 0): ?>
                    <div class="alerta alerta--erro" role="alert">
                        <div>
                            <p><strong>Não foi possível salvar a trilha:</strong></p>
                            <ul class="resumo-erros__lista">
                                <?php foreach ($erros as $erro): ?>
                                    <li><?php echo e($erro); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="campo<?php echo isset($erros['titulo']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="titulo">Título *</label>
                    <input
                        class="campo__controle"
                        id="titulo"
                        name="titulo"
                        type="text"
                        minlength="3"
                        maxlength="100"
                        value="<?php echo e($titulo_trilha); ?>"
                        autocomplete="off"
                        required
                        aria-describedby="titulo-apoio titulo-erro"
                        <?php echo isset($erros['titulo']) ? 'aria-invalid="true"' : ''; ?>
                    >
                    <p class="campo__apoio" id="titulo-apoio">Entre 3 e 100 caracteres.</p>
                    <span class="error-message" id="titulo-erro"><?php echo e(isset($erros['titulo']) ? $erros['titulo'] : 'O título precisa ter entre 3 e 100 caracteres.'); ?></span>
                </div>

                <div class="campo<?php echo isset($erros['descricao']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="descricao">Descrição</label>
                    <textarea
                        class="campo__controle campo__controle--textarea"
                        id="descricao"
                        name="descricao"
                        rows="4"
                        maxlength="500"
                        aria-describedby="descricao-apoio descricao-erro"
                        <?php echo isset($erros['descricao']) ? 'aria-invalid="true"' : ''; ?>
                    ><?php echo e($descricao); ?></textarea>
                    <p class="campo__apoio" id="descricao-apoio">Opcional. Até 500 caracteres.</p>
                    <span class="error-message" id="descricao-erro"><?php echo e(isset($erros['descricao']) ? $erros['descricao'] : 'Máximo de 500 caracteres.'); ?></span>
                </div>

                <div class="campo<?php echo isset($erros['area_id']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="area_id">Área</label>
                    <select
                        class="campo__controle"
                        id="area_id"
                        name="area_id"
                        aria-describedby="area-apoio area-erro"
                        <?php echo isset($erros['area_id']) ? 'aria-invalid="true"' : ''; ?>
                    >
                        <option value=""<?php echo $area_id === null ? ' selected' : ''; ?>>Sem área</option>
                        <?php foreach ($areas as $area): ?>
                            <option
                                value="<?php echo (int) $area['id']; ?>"
                                <?php echo (int) $area['id'] === $area_id ? 'selected' : ''; ?>
                            ><?php echo e($area['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="campo__apoio" id="area-apoio">Opcional. Ajuda a organizar suas trilhas.</p>
                    <span class="error-message" id="area-erro"><?php echo e(isset($erros['area_id']) ? $erros['area_id'] : 'Selecione uma área válida.'); ?></span>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn--primario" type="submit">Salvar alterações</button>
                    <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">Cancelar</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
