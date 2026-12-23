<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Trilha.php';
require_once __DIR__ . '/../includes/classes/Atividade.php';
require_once __DIR__ . '/../includes/ia_exemplos.php';

/*
 * T14 — Revisar sugestões (DESIGN.md §7.15/§7.16, NAVEGACAO.md §4).
 *
 * Lê as sugestões geradas pelo chat simulado que ficam apenas na sessão PHP.
 * A usuária marca o que quer adicionar; somente as marcadas viram
 * atividades da trilha. Nenhum histórico de IA é gravado no banco.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$trilha_id = filter_input(INPUT_GET, 'trilha', FILTER_VALIDATE_INT);
$trilha = null;
$erro_carregar = '';
$erro_geral = '';
$sugestoes = [];
$mapa_sugestoes = [];
$selecionadas_ids = [];

if ($trilha_id === false || $trilha_id === null || $trilha_id <= 0) {
    http_response_code(404);
} else {
    try {
        $registro = Trilha::buscar_para_usuaria($trilha_id, (int) $_SESSION['user_id']);

        if ($registro === null || !empty($registro['is_template'])) {
            http_response_code(404);
        } else {
            $trilha = $registro;
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar trilha para revisão de IA: ' . $erro->getMessage());
        http_response_code(500);
        $erro_carregar = 'Não foi possível carregar a trilha. Tente novamente.';
    }
}

if ($trilha !== null) {
    if (
        isset($_SESSION['ia_sugestoes'][$trilha_id]) &&
        is_array($_SESSION['ia_sugestoes'][$trilha_id])
    ) {
        foreach ($_SESSION['ia_sugestoes'][$trilha_id] as $sugestao) {
            if (!is_array($sugestao)) {
                continue;
            }

            $id_sugestao = isset($sugestao['id'])
                ? filter_var($sugestao['id'], FILTER_VALIDATE_INT)
                : false;
            $titulo = isset($sugestao['titulo']) ? trim((string) $sugestao['titulo']) : '';
            $descricao = isset($sugestao['descricao'])
                ? trim((string) $sugestao['descricao'])
                : '';

            if ($id_sugestao === false || $id_sugestao === null || $id_sugestao <= 0 || $titulo === '') {
                continue;
            }

            $item = [
                'id' => (int) $id_sugestao,
                'titulo' => $titulo,
                'descricao' => $descricao,
            ];
            $sugestoes[] = $item;
            $mapa_sugestoes[(int) $id_sugestao] = $item;
        }
    }

    if (
        isset($_SERVER['REQUEST_METHOD']) &&
        $_SERVER['REQUEST_METHOD'] === 'POST'
    ) {
        $acao = isset($_POST['acao']) && is_string($_POST['acao'])
            ? $_POST['acao']
            : 'adicionar';

        if (!csrf_validar()) {
            $erro_geral = 'Sessão expirada. Tente novamente.';
        } elseif ($acao === 'descartar') {
            unset(
                $_SESSION['ia_sugestoes'][$trilha_id],
                $_SESSION['ia_chat'][$trilha_id]
            );
            $_SESSION['flash'] = 'Sugestões descartadas.';

            header('Location: ' . url_base_projeto() . '/trilhas/ver.php?id=' . (int) $trilha_id);
            exit;
        } elseif (count($sugestoes) === 0) {
            $erro_geral = 'Estas sugestões expiraram. Gere novamente.';
        } else {
            $enviadas = isset($_POST['sugestoes']) && is_array($_POST['sugestoes'])
                ? $_POST['sugestoes']
                : [];
            $selecionadas = [];

            foreach ($enviadas as $valor) {
                if (!is_string($valor) && !is_int($valor)) {
                    continue;
                }

                $id_escolhido = filter_var($valor, FILTER_VALIDATE_INT);

                if ($id_escolhido === false || $id_escolhido === null) {
                    continue;
                }

                $id_escolhido = (int) $id_escolhido;

                if (isset($mapa_sugestoes[$id_escolhido])) {
                    $selecionadas[$id_escolhido] = $mapa_sugestoes[$id_escolhido];
                    $selecionadas_ids[$id_escolhido] = true;
                }
            }

            if (count($selecionadas) === 0) {
                $erro_geral = 'Selecione ao menos uma sugestão.';
            } else {
                $pdo = null;

                try {
                    $pdo = Database::conexao();
                    $pdo->beginTransaction();

                    foreach ($selecionadas as $selecionada) {
                        Atividade::criar(
                            $trilha_id,
                            $selecionada['titulo'],
                            '',
                            true
                        );
                    }

                    $pdo->commit();

                    unset(
                        $_SESSION['ia_sugestoes'][$trilha_id],
                        $_SESSION['ia_chat'][$trilha_id]
                    );
                    $_SESSION['flash'] = 'Sugestões adicionadas à trilha.';

                    header('Location: ' . url_base_projeto() . '/trilhas/ver.php?id=' . (int) $trilha_id);
                    exit;
                } catch (PDOException $erro) {
                    if ($pdo instanceof PDO && $pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    error_log('Falha ao adicionar sugestões de IA: ' . $erro->getMessage());
                    $erro_geral = 'Não foi possível adicionar as sugestões. Tente novamente.';
                }
            }
        }
    }
}

$total_sugestoes = count($sugestoes);

$titulo_pagina = 'Revisar sugestões';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <a class="voltar" href="<?php echo e($trilha !== null ? $url('trilhas/ver.php?id=' . (int) $trilha['id']) : $url('trilhas/index.php')); ?>">← Voltar para a trilha</a>

    <?php if ($erro_carregar !== ''): ?>
        <section class="revisao-ia" aria-labelledby="titulo-revisao-erro">
            <header class="revisao-ia__cabecalho">
                <h1 id="titulo-revisao-erro">Revisar sugestões</h1>
            </header>
            <div class="alerta alerta--erro" role="alert">
                <?php echo e($erro_carregar); ?>
            </div>
        </section>
    <?php elseif ($trilha === null): ?>
        <section class="revisao-ia" aria-labelledby="titulo-trilha-nao-encontrada">
            <header class="revisao-ia__cabecalho">
                <h1 id="titulo-trilha-nao-encontrada">Trilha não encontrada</h1>
                <p class="revisao-ia__subtitulo">Esta trilha não existe ou você não tem acesso a ela.</p>
            </header>
            <p><a class="btn btn--secundario" href="<?php echo e($url('trilhas/index.php')); ?>">Voltar para trilhas</a></p>
        </section>
    <?php else: ?>
        <div class="revisao-ia">
            <header class="revisao-ia__cabecalho">
                <h1>Revisar sugestões</h1>
                <p class="revisao-ia__subtitulo">Só entra na trilha <strong><?php echo e((string) $trilha['titulo']); ?></strong> o que você marcar.</p>
            </header>

            <div class="alerta alerta--aviso" role="note">
                <span aria-hidden="true">!</span>
                <p><?php echo e(ia_aviso_simulacao()); ?></p>
            </div>

            <?php if ($erro_geral !== ''): ?>
                <div class="alerta alerta--erro" role="alert">
                    <?php echo e($erro_geral); ?>
                </div>
            <?php endif; ?>

            <?php if ($total_sugestoes === 0): ?>
                <div class="alerta alerta--aviso" role="status">
                    <span aria-hidden="true">!</span>
                    <p>Nenhuma sugestão disponível. Gere novamente.</p>
                </div>

                <div class="revisao-ia__acoes">
                    <a class="btn btn--primario" href="<?php echo e($url('ia/chat.php?trilha=' . (int) $trilha['id'] . '&novo=1')); ?>">Ir para o chat</a>
                    <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">Voltar para a trilha</a>
                </div>
            <?php else: ?>
                <form
                    action="<?php echo e($url('ia/revisar.php?trilha=' . (int) $trilha['id'])); ?>"
                    method="post"
                >
                    <?php echo csrf_campo(); ?>
                    <div class="sugestoes__barra">
                        <p class="sugestoes__contagem" id="sugestoes-contagem" role="status" aria-live="polite">
                            <strong id="sugestoes-selecionadas">0</strong>
                            de <span id="sugestoes-total"><?php echo (int) $total_sugestoes; ?></span> selecionadas
                        </p>

                        <button class="btn btn--discreto" type="button" id="selecionar-todas">Selecionar todas</button>
                    </div>

                    <ul class="sugestoes__lista" id="lista-sugestoes" role="list">
                        <?php foreach ($sugestoes as $sugestao): ?>
                            <?php
                            $id_campo = 'sugestao-' . (int) $sugestao['id'];
                            $marcada = isset($selecionadas_ids[(int) $sugestao['id']]);
                            ?>
                            <li>
                                <label class="sugestao<?php echo $marcada ? ' sugestao--selecionada' : ''; ?>" for="<?php echo e($id_campo); ?>">
                                    <span class="sugestao__marcador">
                                        <input
                                            class="sugestao__checkbox"
                                            type="checkbox"
                                            id="<?php echo e($id_campo); ?>"
                                            name="sugestoes[]"
                                            value="<?php echo (int) $sugestao['id']; ?>"
                                            aria-label="Selecionar sugestão: <?php echo e($sugestao['titulo']); ?>"
                                            <?php echo $marcada ? 'checked' : ''; ?>
                                        >
                                    </span>

                                    <span class="sugestao__conteudo">
                                        <span class="sugestao__badge">Sugestão IA</span>
                                        <span class="sugestao__titulo">
                                            <?php echo e($sugestao['titulo']); ?>
                                            <span class="sugestao__check-icone">✓ Selecionada</span>
                                        </span>
                                        <span class="sugestao__descricao"><?php echo e($sugestao['descricao']); ?></span>
                                    </span>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="revisao-ia__acoes">
                        <button
                            class="btn btn--primario"
                            type="submit"
                            name="acao"
                            value="adicionar"
                            id="adicionar-selecionadas"
                            disabled
                            aria-disabled="true"
                        >Adicionar selecionadas</button>

                        <a class="btn btn--secundario" href="<?php echo e($url('ia/chat.php?trilha=' . (int) $trilha['id'] . '&novo=1')); ?>">Gerar novamente</a>

                        <button
                            class="btn btn--discreto"
                            type="submit"
                            name="acao"
                            value="descartar"
                        >Descartar sugestões</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
