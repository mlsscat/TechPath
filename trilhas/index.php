<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

/*
 * T6 — Minhas trilhas (DESIGN.md §7.4/§7.5/§7.11, NAVEGACAO.md §4).
 *
 * Lista as trilhas da usuária e os modelos lidos do banco. As trilhas
 * próprias mostram progresso e ações de editar/excluir; os modelos ficam
 * na aba separada "Modelos", com a ação de personalizar.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$usuaria = usuaria_atual();
$usuaria_id = $usuaria !== null ? (int) $usuaria['id'] : 0;

$aba = isset($_GET['aba']) ? (string) $_GET['aba'] : 'minhas';
if ($aba !== 'modelos') {
    $aba = 'minhas';
}

$erro_trilhas = '';
$trilhas = [];
$modelos = [];

try {
    $consulta = $pdo->prepare(
        'SELECT t.id, t.titulo, t.descricao, t.area_id, t.is_template, ' .
        't.criado_em, t.atualizado_em, a.nome AS area_nome, ' .
        '(SELECT COUNT(*) FROM activities at WHERE at.trail_id = t.id) ' .
        'AS total_atividades, ' .
        '(SELECT COUNT(*) FROM activities at WHERE at.trail_id = t.id ' .
        "AND at.status = 'concluida') AS concluidas_atividades " .
        'FROM trails t ' .
        'LEFT JOIN areas a ON a.id = t.area_id ' .
        'WHERE t.user_id = :user_id ' .
        'ORDER BY t.atualizado_em DESC'
    );
    $consulta->execute(['user_id' => $usuaria_id]);
    $trilhas = $consulta->fetchAll();

    $consulta = $pdo->prepare(
        'SELECT t.id, t.titulo, t.descricao, t.area_id, t.is_template, ' .
        'a.nome AS area_nome ' .
        'FROM trails t ' .
        'LEFT JOIN areas a ON a.id = t.area_id ' .
        'WHERE t.is_template = 1 ' .
        'ORDER BY t.titulo'
    );
    $consulta->execute();
    $modelos = $consulta->fetchAll();
} catch (PDOException $erro) {
    error_log('Falha ao carregar trilhas: ' . $erro->getMessage());
    $erro_trilhas = 'Não foi possível carregar as trilhas. Tente novamente.';
}

$percentual = function (int $concluidas, int $total): int {
    if ($total <= 0) {
        return 0;
    }

    $valor = (int) round(($concluidas / $total) * 100);

    return max(0, min(100, $valor));
};

$resumir = function ($texto, int $limite = 120): string {
    $texto = trim((string) $texto);

    if ($texto === '') {
        return '';
    }

    if (mb_strlen($texto, 'UTF-8') <= $limite) {
        return $texto;
    }

    return rtrim(mb_substr($texto, 0, $limite - 1, 'UTF-8')) . '…';
};

$pastel_por_area = [
    'Frontend' => 'rosa',
    'Backend' => 'ceu',
    'Dados' => 'manteiga',
    'Design' => 'menta',
    'UX/UI Design' => 'menta',
    'Segurança' => 'pessego',
    'Mobile' => 'rosa',
];

$pastel_da_trilha = function (array $trilha) use ($pastel_por_area) {
    $area = isset($trilha['area_nome']) ? trim((string) $trilha['area_nome']) : '';

    if ($area === '') {
        return null;
    }

    if (isset($pastel_por_area[$area])) {
        return $pastel_por_area[$area];
    }

    $area_id = isset($trilha['area_id']) ? (int) $trilha['area_id'] : 0;
    if ($area_id <= 0) {
        return null;
    }

    $pastels = ['rosa', 'ceu', 'manteiga', 'menta', 'pessego'];

    return $pastels[($area_id - 1) % count($pastels)];
};

$nome_da_area = function (array $trilha): string {
    $area = isset($trilha['area_nome']) ? trim((string) $trilha['area_nome']) : '';

    return $area !== '' ? $area : 'Sem área';
};

$data_atualizacao = function ($data): string {
    $timestamp = strtotime((string) $data);

    return $timestamp === false ? '' : date('d/m/Y', $timestamp);
};

$flash = isset($_SESSION['flash']) && is_string($_SESSION['flash'])
    ? trim((string) $_SESSION['flash'])
    : '';
unset($_SESSION['flash']);

$flash_erro = isset($_SESSION['flash_erro']) && is_string($_SESSION['flash_erro'])
    ? trim((string) $_SESSION['flash_erro'])
    : '';
unset($_SESSION['flash_erro']);

$titulo_pagina = 'Minhas trilhas';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Ícones de ação dos cartões de trilha. */
    .cartao__acoes--icones {
        justify-content: flex-end;
    }

    .cartao__icone {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        padding: 0;
        border: 0;
        border-radius: var(--raio-md);
        background: transparent;
        color: var(--cor-texto-suave);
        cursor: pointer;
        transition: background-color var(--transicao), color var(--transicao);
    }

    .cartao__icone:hover {
        background: var(--cor-destaque-suave);
        color: var(--cor-primaria);
    }

    .cartao__icone--perigo:hover {
        background: var(--cor-erro-clara);
        color: var(--cor-erro);
    }

    .cartao__icone svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }
</style>

<div class="container">
    <div class="trilhas__cabecalho">
        <h1>Minhas trilhas</h1>
        <a class="btn btn--primario trilhas__criar" href="<?php echo e($url('trilhas/criar.php')); ?>">Criar trilha</a>
    </div>

    <nav class="abas" aria-label="Visualização das trilhas">
        <a
            class="abas__item<?php echo $aba === 'minhas' ? ' abas__item--ativo' : ''; ?>"
            href="<?php echo e($url('trilhas/index.php')); ?>"
            <?php echo $aba === 'minhas' ? 'aria-current="page"' : ''; ?>
        >Minhas trilhas</a>
        <a
            class="abas__item<?php echo $aba === 'modelos' ? ' abas__item--ativo' : ''; ?>"
            href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>"
            <?php echo $aba === 'modelos' ? 'aria-current="page"' : ''; ?>
        >Modelos</a>
    </nav>

    <?php if ($flash !== ''): ?>
        <div class="alerta alerta--sucesso" role="status">
            <?php echo e($flash); ?>
        </div>
    <?php endif; ?>

    <?php if ($flash_erro !== ''): ?>
        <div class="alerta alerta--erro" role="alert">
            <?php echo e($flash_erro); ?>
        </div>
    <?php endif; ?>

    <?php if ($erro_trilhas !== ''): ?>
        <div class="alerta alerta--erro" role="alert">
            <?php echo e($erro_trilhas); ?>
        </div>
    <?php endif; ?>

    <?php if ($aba === 'modelos'): ?>
        <div class="trilhas__cabecalho">
            <h2>Trilhas modelo</h2>
        </div>

        <?php if ($erro_trilhas === '' && count($modelos) === 0): ?>
            <div class="alerta alerta--info" role="status">
                Nenhum modelo disponível.
            </div>
        <?php elseif (count($modelos) > 0): ?>
            <div class="grid">
                <?php foreach ($modelos as $modelo): ?>
                    <?php
                    $area_modelo = $nome_da_area($modelo);
                    $pastel_modelo = $pastel_da_trilha($modelo);
                    ?>
                    <article class="cartao">
                        <div class="cartao__topo">
                            <div class="cartao__badges">
                                <span class="badge<?php echo $pastel_modelo !== null ? ' badge--' . e($pastel_modelo) : ''; ?>"><?php echo e($area_modelo); ?></span>
                            </div>
                        </div>

                        <h3 class="cartao__titulo"><?php echo e($modelo['titulo']); ?></h3>
                        <p class="cartao__descricao"><?php echo e((string) $modelo['descricao']); ?></p>

                        <div class="cartao__acoes">
                            <div class="cartao__acoes-principais">
                                <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/personalizar.php?id=' . (int) $modelo['id'])); ?>">Personalizar</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <h2 class="visualmente-oculto">Suas trilhas</h2>

        <?php if ($erro_trilhas === '' && count($trilhas) === 0): ?>
            <div class="grid">
                <article class="cartao">
                    <h2 class="cartao__titulo">Você ainda não criou trilhas.</h2>
                    <p class="cartao__descricao">Comece criando sua primeira trilha de estudos.</p>
                    <div class="cartao__acoes">
                        <a class="btn btn--primario" href="<?php echo e($url('trilhas/criar.php')); ?>">Criar trilha</a>
                    </div>
                </article>
            </div>
        <?php elseif (count($trilhas) > 0): ?>
            <div class="grid">
                <?php foreach ($trilhas as $trilha): ?>
                    <?php
                    $total = (int) $trilha['total_atividades'];
                    $concluidas = (int) $trilha['concluidas_atividades'];
                    $pct = $percentual($concluidas, $total);
                    $concluida = $total > 0 && $pct >= 100;
                    $area = $nome_da_area($trilha);
                    $pastel = $pastel_da_trilha($trilha);
                    $atualizada_em = $data_atualizacao($trilha['atualizado_em']);
                    ?>
                    <article class="cartao<?php echo $concluida ? ' cartao--destaque' : ''; ?>">
                        <div class="cartao__topo">
                            <div class="cartao__badges">
                                <span class="badge<?php echo $pastel !== null ? ' badge--' . e($pastel) : ''; ?>"><?php echo e($area); ?></span>
                                <?php if ($concluida): ?>
                                    <span class="badge badge--concluida">Concluída</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($atualizada_em !== ''): ?>
                                <span class="cartao__meta">Atualizada em <?php echo e($atualizada_em); ?></span>
                            <?php endif; ?>
                        </div>

                        <h3 class="cartao__titulo">
                            <a href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>"><?php echo e($trilha['titulo']); ?></a>
                        </h3>
                        <p class="cartao__descricao"><?php echo e($resumir($trilha['descricao'])); ?></p>

                        <p class="cartao__progresso"><?php echo e($concluidas . ' de ' . $total . ' atividades — ' . $pct . '%'); ?></p>
                        <progress
                            class="progresso<?php echo $concluida ? ' progresso--concluido' : ''; ?>"
                            value="<?php echo (int) $pct; ?>"
                            max="100"
                            aria-label="Progresso da trilha <?php echo e($trilha['titulo']); ?>"
                        ><?php echo (int) $pct; ?>%</progress>

                        <div class="cartao__acoes cartao__acoes--icones">
                            <a
                                class="cartao__icone"
                                href="<?php echo e($url('trilhas/editar.php?id=' . (int) $trilha['id'])); ?>"
                                aria-label="Editar trilha"
                                title="Editar trilha"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                </svg>
                            </a>

                            <button
                                class="cartao__icone cartao__icone--perigo"
                                type="button"
                                data-excluir-trilha
                                data-trilha-nome="<?php echo e($trilha['titulo']); ?>"
                                data-trilha-id="<?php echo (int) $trilha['id']; ?>"
                                aria-label="Excluir trilha"
                                title="Excluir trilha"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M3 6h18"></path>
                                    <path d="M8 6V4h8v2"></path>
                                    <path d="m19 6-1 14H6L5 6"></path>
                                    <path d="M10 11v5"></path>
                                    <path d="M14 11v5"></path>
                                </svg>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<dialog
    class="dialogo-excluir"
    id="dialogo-excluir"
    aria-labelledby="dialogo-excluir-titulo"
    aria-describedby="dialogo-excluir-texto"
>
    <form
        class="dialogo-excluir__form"
        action="<?php echo e($url('trilhas/excluir.php')); ?>"
        method="post"
        data-form-excluir
    >
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="id" value="" data-excluir-id>

        <h2 class="dialogo-excluir__titulo" id="dialogo-excluir-titulo">
            Excluir a trilha "<span id="nome-trilha-excluir"></span>"?
        </h2>
        <p class="dialogo-excluir__texto" id="dialogo-excluir-texto">
            As atividades dela também serão excluídas. Esta ação não pode ser desfeita.
        </p>

        <div class="dialogo-excluir__acoes">
            <button class="btn btn--discreto" type="button" data-fechar-dialogo>Cancelar</button>
            <div class="dialogo-excluir__perigo">
                <button class="btn btn--perigo" type="submit" data-confirmar-exclusao>Excluir</button>
            </div>
        </div>
    </form>
</dialog>

<?php require __DIR__ . '/../includes/footer.php'; ?>
