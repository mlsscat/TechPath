<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
exigir_login();

require __DIR__ . '/includes/db.php';

/*
 * T5 — Painel (DESIGN.md §7.4/§7.11, NAVEGACAO.md §4).
 *
 * Visão geral com os dados reais da usuária logada: trilhas em andamento,
 * trilhas concluídas, atividades pendentes e o próximo passo. Todas as
 * consultas filtram por user_id e ignoram as trilhas modelo.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$nome = isset($_SESSION['nome']) ? trim((string) $_SESSION['nome']) : '';
$usuaria_id = (int) $_SESSION['user_id'];

$trilhas = [];
$erro_painel = '';

try {
    $consulta = $pdo->prepare(
        'SELECT t.id, t.titulo, t.descricao, t.area_id, t.atualizado_em, ' .
        'a.nome AS area_nome, ' .
        'COUNT(act.id) AS total, ' .
        "COALESCE(SUM(CASE WHEN act.status = 'concluida' THEN 1 ELSE 0 END), 0) AS concluidas " .
        'FROM trails t ' .
        'LEFT JOIN areas a ON a.id = t.area_id ' .
        'LEFT JOIN activities act ON act.trail_id = t.id ' .
        'WHERE t.user_id = :user_id AND t.is_template = 0 ' .
        'GROUP BY t.id ' .
        'ORDER BY t.atualizado_em DESC'
    );
    $consulta->execute(['user_id' => $usuaria_id]);
    $trilhas = $consulta->fetchAll();
} catch (PDOException $erro) {
    error_log('Falha ao carregar o painel: ' . $erro->getMessage());
    $erro_painel = 'Não foi possível carregar o painel. Tente novamente.';
}

$percentual = function (int $concluidas, int $total): int {
    if ($total <= 0) {
        return 0;
    }

    $valor = (int) round(($concluidas / $total) * 100);

    return max(0, min(100, $valor));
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

$nome_da_area = function (array $trilha): string {
    $area = isset($trilha['area_nome']) ? trim((string) $trilha['area_nome']) : '';

    return $area !== '' ? $area : 'Sem área';
};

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

$data_atualizacao = function ($data): string {
    $timestamp = strtotime((string) $data);

    return $timestamp === false ? '' : date('d/m/Y', $timestamp);
};

$trilhas_em_andamento = 0;
$trilhas_concluidas = 0;
$atividades_pendentes = 0;

foreach ($trilhas as $indice => $trilha) {
    $total = (int) $trilha['total'];
    $concluidas = (int) $trilha['concluidas'];
    $pct = $percentual($concluidas, $total);

    $trilhas[$indice]['total'] = $total;
    $trilhas[$indice]['concluidas'] = $concluidas;
    $trilhas[$indice]['pct'] = $pct;
    $trilhas[$indice]['ordem'] = $indice;

    if ($total > 0 && $pct < 100) {
        $trilhas_em_andamento++;
    }

    if ($pct === 100) {
        $trilhas_concluidas++;
    }

    $atividades_pendentes += max(0, $total - $concluidas);
}

$destaque = null;
$proxima = null;

if (count($trilhas) > 0) {
    $ordenadas = $trilhas;

    usort($ordenadas, function (array $a, array $b): int {
        if ($a['pct'] !== $b['pct']) {
            return $b['pct'] <=> $a['pct'];
        }

        return $a['ordem'] <=> $b['ordem'];
    });

    foreach ($ordenadas as $trilha) {
        if ($trilha['pct'] < 100) {
            $destaque = $trilha;
            break;
        }
    }

    if ($destaque === null) {
        $destaque = $ordenadas[0];
    }

    foreach ($ordenadas as $trilha) {
        if ((int) $trilha['id'] !== (int) $destaque['id']) {
            $proxima = $trilha;
            break;
        }
    }
}

$titulo_pagina = 'Painel';
$pagina_ativa = 'painel';
require __DIR__ . '/includes/header.php';
?>
<style>
    /* Estilos locais desta tela, conforme DESIGN.md §7.4/§7.5/§7.11. */
    .visualmente-oculto {
        position: absolute;
        width: 1px;
        height: 1px;
        margin: -1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .painel__cabecalho {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
    }

    .painel__titulo {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .painel__subtitulo {
        max-width: 60ch;
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 1.0625rem;
    }

    .painel__acoes {
        display: flex;
        flex-direction: column;
        gap: var(--esp-3);
    }

    .painel__acoes .btn {
        width: 100%;
    }

    .resumo {
        display: grid;
        grid-template-columns: 1fr;
        gap: var(--esp-4);
        margin-top: var(--esp-6);
    }

    .resumo__cartao {
        display: flex;
        flex-direction: column;
        gap: var(--esp-1);
        padding: var(--esp-5);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-lg);
        background: var(--cor-superficie);
    }

    .resumo__numero {
        font-size: 2rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
    }

    .resumo__rotulo {
        color: var(--cor-texto-suave);
        font-size: 0.9375rem;
    }

    .continue {
        margin-top: var(--esp-7);
    }

    .continue__grade {
        display: grid;
        grid-template-columns: 1fr;
        gap: var(--esp-4);
        margin-top: var(--esp-4);
    }

    .cartao {
        display: flex;
        flex-direction: column;
        gap: var(--esp-3);
        height: 100%;
        padding: var(--esp-5);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-lg);
        background: var(--cor-superficie);
    }

    .cartao--destaque {
        border: 2px solid var(--cor-rosa);
        border-radius: var(--raio-xl);
        background: var(--cor-destaque-suave);
        box-shadow: var(--sombra-3);
    }

    .cartao--destaque .cartao__titulo {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .cartao__topo {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: var(--esp-2);
    }

    .cartao__badges {
        display: flex;
        flex-wrap: wrap;
        gap: var(--esp-1);
    }

    .cartao__meta {
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
    }

    .cartao__titulo {
        font-size: 1.125rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .cartao__descricao {
        color: var(--cor-texto-suave);
        font-size: 0.9375rem;
    }

    .cartao__progresso {
        color: var(--cor-texto);
        font-size: 0.9375rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1.4;
    }

    .cartao__acoes {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--esp-2);
        margin-top: auto;
        padding-top: var(--esp-2);
    }

    .cartao .btn--compacto {
        min-height: 44px;
        padding-inline: var(--esp-3);
        font-size: 0.875rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: var(--raio-pill);
        color: var(--cor-texto);
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .badge--rosa {
        background: var(--cor-destaque-clara);
    }

    .badge--ceu {
        background: var(--cor-ceu-clara);
    }

    .badge--manteiga {
        background: var(--cor-manteiga-clara);
    }

    .badge--menta {
        background: var(--cor-menta-clara);
    }

    .badge--pessego {
        background: var(--cor-pessego-claro);
    }

    .progresso {
        display: block;
        width: 100%;
        height: 8px;
        border: 0;
        border-radius: var(--raio-pill);
        background: var(--cor-primaria-clara);
        appearance: none;
        -webkit-appearance: none;
        overflow: hidden;
    }

    .progresso::-webkit-progress-bar {
        background: var(--cor-primaria-clara);
        border-radius: var(--raio-pill);
    }

    .progresso::-webkit-progress-value {
        background: var(--cor-primaria);
        border-radius: var(--raio-pill);
    }

    .progresso::-moz-progress-bar {
        background: var(--cor-primaria);
        border-radius: var(--raio-pill);
    }

    .progresso--concluido::-webkit-progress-value {
        background: var(--cor-conquista);
    }

    .progresso--concluido::-moz-progress-bar {
        background: var(--cor-conquista);
    }

    @media (min-width: 640px) {
        .painel__cabecalho {
            flex-direction: row;
            align-items: flex-end;
            justify-content: space-between;
        }

        .painel__acoes {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .painel__acoes .btn {
            width: auto;
        }

        .resumo {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (min-width: 768px) {
        .painel__titulo {
            font-size: 2.5rem;
        }

        .continue__grade {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<div class="container">
    <section aria-labelledby="titulo-painel">
        <div class="painel__cabecalho">
            <div>
                <h1 class="painel__titulo" id="titulo-painel">Olá, <?php echo e($nome); ?></h1>
                <p class="painel__subtitulo">Aqui está o seu caminho até agora.</p>
            </div>

            <div class="painel__acoes">
                <a class="btn btn--primario" href="<?php echo e($url('trilhas/criar.php')); ?>">Criar trilha</a>
                <a class="btn btn--secundario" href="<?php echo e($url('areas/index.php')); ?>">Explorar áreas</a>
            </div>
        </div>

        <h2 class="visualmente-oculto">Resumo das suas trilhas</h2>

        <ul class="resumo">
            <li class="resumo__cartao">
                <strong class="resumo__numero"><?php echo (int) $trilhas_em_andamento; ?></strong>
                <span class="resumo__rotulo">Trilhas em andamento</span>
            </li>
            <li class="resumo__cartao">
                <strong class="resumo__numero"><?php echo (int) $trilhas_concluidas; ?></strong>
                <span class="resumo__rotulo">Trilhas concluídas</span>
            </li>
            <li class="resumo__cartao">
                <strong class="resumo__numero"><?php echo (int) $atividades_pendentes; ?></strong>
                <span class="resumo__rotulo">Atividades pendentes</span>
            </li>
        </ul>
    </section>

    <?php if ($erro_painel !== ''): ?>
        <div class="alerta alerta--erro" role="alert">
            <?php echo e($erro_painel); ?>
        </div>
    <?php elseif (count($trilhas) === 0): ?>
        <section class="continue" aria-labelledby="titulo-comece">
            <h2 id="titulo-comece">Comece por aqui</h2>

            <article class="cartao">
                <h3 class="cartao__titulo">Você ainda não criou trilhas.</h3>
                <p class="cartao__descricao">Comece criando sua primeira trilha de estudos.</p>

                <div class="cartao__acoes">
                    <a class="btn btn--primario" href="<?php echo e($url('trilhas/criar.php')); ?>">Criar trilha</a>
                </div>
            </article>
        </section>
    <?php else: ?>
        <section class="continue" aria-labelledby="titulo-continue">
            <h2 id="titulo-continue">Continue de onde parou</h2>

            <div class="continue__grade">
                <?php if ($destaque !== null): ?>
                    <?php
                    $area_destaque = $nome_da_area($destaque);
                    $pastel_destaque = $pastel_da_trilha($destaque);
                    $pct_destaque = (int) $destaque['pct'];
                    $data_destaque = $data_atualizacao($destaque['atualizado_em']);
                    ?>
                    <article class="cartao cartao--destaque">
                        <div class="cartao__topo">
                            <div class="cartao__badges">
                                <span class="badge<?php echo $pastel_destaque !== null ? ' badge--' . e($pastel_destaque) : ''; ?>"><?php echo e($area_destaque); ?></span>
                            </div>
                            <?php if ($data_destaque !== ''): ?>
                                <span class="cartao__meta">Atualizada em <?php echo e($data_destaque); ?></span>
                            <?php endif; ?>
                        </div>

                        <h3 class="cartao__titulo">
                            <a href="<?php echo e($url('trilhas/ver.php?id=' . (int) $destaque['id'])); ?>"><?php echo e($destaque['titulo']); ?></a>
                        </h3>
                        <p class="cartao__descricao"><?php echo e((string) $destaque['descricao']); ?></p>

                        <p class="cartao__progresso"><?php echo e($destaque['concluidas'] . ' de ' . $destaque['total'] . ' — ' . $pct_destaque . '%'); ?></p>
                        <progress
                            class="progresso<?php echo $pct_destaque >= 100 ? ' progresso--concluido' : ''; ?>"
                            value="<?php echo (int) $pct_destaque; ?>"
                            max="100"
                            aria-label="Progresso da trilha <?php echo e($destaque['titulo']); ?>"
                        ><?php echo (int) $pct_destaque; ?>%</progress>

                        <div class="cartao__acoes">
                            <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $destaque['id'])); ?>">Continuar</a>
                        </div>
                    </article>
                <?php endif; ?>

                <?php if ($proxima !== null): ?>
                    <?php
                    $area_proxima = $nome_da_area($proxima);
                    $pastel_proxima = $pastel_da_trilha($proxima);
                    $pct_proxima = (int) $proxima['pct'];
                    $data_proxima = $data_atualizacao($proxima['atualizado_em']);
                    ?>
                    <article class="cartao">
                        <div class="cartao__topo">
                            <div class="cartao__badges">
                                <span class="badge<?php echo $pastel_proxima !== null ? ' badge--' . e($pastel_proxima) : ''; ?>"><?php echo e($area_proxima); ?></span>
                            </div>
                            <?php if ($data_proxima !== ''): ?>
                                <span class="cartao__meta">Atualizada em <?php echo e($data_proxima); ?></span>
                            <?php endif; ?>
                        </div>

                        <h3 class="cartao__titulo">
                            <a href="<?php echo e($url('trilhas/ver.php?id=' . (int) $proxima['id'])); ?>"><?php echo e($proxima['titulo']); ?></a>
                        </h3>
                        <p class="cartao__descricao"><?php echo e((string) $proxima['descricao']); ?></p>

                        <p class="cartao__progresso"><?php echo e($proxima['concluidas'] . ' de ' . $proxima['total'] . ' — ' . $pct_proxima . '%'); ?></p>
                        <progress
                            class="progresso<?php echo $pct_proxima >= 100 ? ' progresso--concluido' : ''; ?>"
                            value="<?php echo (int) $pct_proxima; ?>"
                            max="100"
                            aria-label="Progresso da trilha <?php echo e($proxima['titulo']); ?>"
                        ><?php echo (int) $pct_proxima; ?>%</progress>

                        <div class="cartao__acoes">
                            <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $proxima['id'])); ?>">Abrir</a>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
