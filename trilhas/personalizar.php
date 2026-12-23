<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Trilha.php';
require_once __DIR__ . '/../includes/classes/Atividade.php';

/*
 * T10 — Personalizar modelo (DESIGN.md §7.1/§7.2/§7.6, NAVEGACAO.md §4).
 *
 * Carrega um modelo (is_template = 1) pelo parâmetro ?modelo= (ou ?id=, por
 * compatibilidade) e, no POST com CSRF, cria uma cópia própria da usuária
 * com as atividades do modelo. O modelo original nunca é alterado.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$modelo_id = null;
$modelo = null;
$atividades_modelo = [];
$erros = [];
$erro_carregar = '';
$nome_sugerido = '';

$modelo_get = filter_input(INPUT_GET, 'modelo', FILTER_VALIDATE_INT);

if ($modelo_get === false || $modelo_get === null || $modelo_get <= 0) {
    $id_get = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id_get !== false && $id_get !== null && $id_get > 0) {
        $modelo_get = $id_get;
    }
}

if ($modelo_get !== false && $modelo_get !== null && $modelo_get > 0) {
    $modelo_id = (int) $modelo_get;
} else {
    $modelo_post = filter_input(INPUT_POST, 'modelo_id', FILTER_VALIDATE_INT);

    if ($modelo_post !== false && $modelo_post !== null && $modelo_post > 0) {
        $modelo_id = (int) $modelo_post;
    }
}

if ($modelo_id === null) {
    http_response_code(404);
} else {
    try {
        $registro = Trilha::buscar_para_usuaria($modelo_id, (int) $_SESSION['user_id']);

        if ($registro === null || empty($registro['is_template'])) {
            http_response_code(404);
        } else {
            $modelo = $registro;
            $atividades_modelo = Atividade::listar_da_trilha($modelo_id);
            $nome_sugerido = (string) $modelo['titulo'] . ' — minha versão';
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar modelo para personalização: ' . $erro->getMessage());
        http_response_code(500);
        $erro_carregar = 'Não foi possível carregar o modelo. Tente novamente.';
    }
}

$nome = $nome_sugerido;

if (
    $modelo !== null &&
    isset($_SERVER['REQUEST_METHOD']) &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $nome = isset($_POST['nome']) ? trim((string) $_POST['nome']) : '';

    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        if ($nome === '') {
            $erros['nome'] = 'Informe o nome da minha trilha.';
        } elseif (
            mb_strlen($nome, 'UTF-8') < 3 ||
            mb_strlen($nome, 'UTF-8') > 100
        ) {
            $erros['nome'] = 'O nome precisa ter entre 3 e 100 caracteres.';
        }
    }

    if (count($erros) === 0) {
        $pdo = null;

        try {
            $pdo = Database::conexao();
            $pdo->beginTransaction();

            $area_id = isset($modelo['area_id']) &&
                $modelo['area_id'] !== null &&
                $modelo['area_id'] !== ''
                ? (int) $modelo['area_id']
                : null;

            Trilha::criar(
                (int) $_SESSION['user_id'],
                $area_id,
                $nome,
                (string) $modelo['descricao']
            );

            $nova_trilha_id = (int) $pdo->lastInsertId();

            foreach ($atividades_modelo as $atividade) {
                $link = isset($atividade['link']) && $atividade['link'] !== null
                    ? (string) $atividade['link']
                    : '';
                $origem_ia = !empty($atividade['origem_ia']);

                Atividade::criar(
                    $nova_trilha_id,
                    (string) $atividade['titulo'],
                    $link,
                    $origem_ia
                );
            }

            $pdo->commit();

            $_SESSION['flash'] = 'Trilha criada a partir do modelo. Personalize como quiser.';
            header('Location: ' . url_base_projeto() . '/trilhas/ver.php?id=' . $nova_trilha_id);
            exit;
        } catch (PDOException $erro) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Falha ao copiar modelo de trilha: ' . $erro->getMessage());
            $erros['geral'] = 'Não foi possível criar a cópia do modelo. Tente novamente.';
        }
    }
}

$titulo_pagina = $modelo !== null ? 'Personalizar modelo' : 'Modelo não encontrado';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>">← Voltar para modelos</a>

    <?php if ($erro_carregar !== ''): ?>
        <div class="alerta alerta--erro" role="alert">
            <?php echo e($erro_carregar); ?>
        </div>
    <?php elseif ($modelo === null): ?>
        <h1 id="titulo-pagina">Modelo não encontrado</h1>
        <p>Este modelo não existe ou não está disponível para personalização.</p>
        <p><a class="btn btn--secundario" href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>">Voltar para modelos</a></p>
    <?php else: ?>
        <div class="formulario-trilha">
            <header class="formulario-trilha__cabecalho">
                <h1 id="titulo-pagina">Personalizar modelo</h1>
                <p class="formulario-trilha__obrigatorio">* obrigatório</p>
            </header>

            <article class="modelo-previa" aria-labelledby="modelo-titulo">
                <span class="badge">Modelo</span>
                <h2 class="modelo-previa__titulo" id="modelo-titulo"><?php echo e((string) $modelo['titulo']); ?></h2>
                <p class="modelo-previa__descricao"><?php echo e((string) $modelo['descricao']); ?></p>
                <p class="modelo-previa__contagem"><?php echo count($atividades_modelo); ?> atividades</p>
            </article>

            <div class="alerta alerta--info alerta--modelo" role="status">
                <span aria-hidden="true">i</span>
                <span>O modelo original não será alterado.</span>
            </div>

            <?php if (count($atividades_modelo) === 0): ?>
                <div class="alerta alerta--aviso" role="status">
                    <span aria-hidden="true">!</span>
                    <span>Este modelo ainda não tem atividades.</span>
                </div>
            <?php endif; ?>

            <form
                class="formulario"
                action="personalizar.php?modelo=<?php echo (int) $modelo['id']; ?>"
                method="post"
                aria-labelledby="titulo-pagina"
            >
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="modelo_id" value="<?php echo (int) $modelo['id']; ?>">

                <?php if (count($erros) > 0): ?>
                    <div class="alerta alerta--erro" role="alert">
                        <div>
                            <p><strong>Não foi possível criar a cópia:</strong></p>
                            <ul class="resumo-erros__lista">
                                <?php foreach ($erros as $erro): ?>
                                    <li><?php echo e($erro); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="campo<?php echo isset($erros['nome']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="nome">Nome da minha trilha *</label>
                    <input
                        class="campo__controle"
                        id="nome"
                        name="nome"
                        type="text"
                        value="<?php echo e($nome); ?>"
                        minlength="3"
                        maxlength="100"
                        autocomplete="off"
                        aria-describedby="nome-apoio"
                        required
                        <?php echo isset($erros['nome']) ? 'aria-invalid="true"' : ''; ?>
                    >
                    <p class="campo__apoio" id="nome-apoio">Você pode mudar o nome depois.</p>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn--primario" type="submit">Criar minha cópia</button>
                    <a class="btn btn--discreto" href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>">Cancelar</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
