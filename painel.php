<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
exigir_login();

/*
 * T5 — Painel (DESIGN.md §7.4/§7.11, NAVEGACAO.md §4).
 *
 * Visão geral com dados de exemplo fixos. A consulta ao banco entra na
 * Fase 5 do PLANO.md; até lá, esta página valida a saudação, os cartões
 * de resumo, o destaque de progresso e a responsividade.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$nome = isset($_SESSION['nome']) ? trim((string) $_SESSION['nome']) : '';

$trilhas = [
    [
        'id' => 1,
        'titulo' => 'Fundamentos de Web',
        'area' => 'Frontend',
        'pastel' => 'rosa',
        'descricao' => 'HTML, CSS e o primeiro JavaScript.',
        'concluidas' => 6,
        'total' => 8,
        'ultima' => 'há 2 dias',
    ],
    [
        'id' => 2,
        'titulo' => 'Lógica com Python',
        'area' => 'Dados',
        'pastel' => 'manteiga',
        'descricao' => 'Variáveis, condições e repetições na prática.',
        'concluidas' => 2,
        'total' => 5,
        'ultima' => 'há 5 dias',
    ],
    [
        'id' => 3,
        'titulo' => 'Design de Interfaces',
        'area' => 'UX/UI Design',
        'pastel' => 'menta',
        'descricao' => 'Hierarquia, tipografia e testes de usabilidade.',
        'concluidas' => 4,
        'total' => 4,
        'ultima' => 'há 1 semana',
    ],
    [
        'id' => 4,
        'titulo' => 'Introdução ao Backend',
        'area' => 'Backend',
        'pastel' => 'ceu',
        'descricao' => 'Servidor, banco de dados e primeiras APIs.',
        'concluidas' => 0,
        'total' => 6,
        'ultima' => 'há 2 semanas',
    ],
];

$percentual = function (array $trilha): int {
    if ($trilha['total'] <= 0) {
        return 0;
    }

    $valor = (int) round(($trilha['concluidas'] / $trilha['total']) * 100);

    return max(0, min(100, $valor));
};

$em_andamento = 0;
$concluidas = 0;
$atividades_pendentes = 0;
$ativas = [];

foreach ($trilhas as $trilha) {
    $pct = $percentual($trilha);

    if ($pct >= 100) {
        $concluidas++;
    } else {
        $em_andamento++;
        $ativas[] = $trilha;
    }

    $atividades_pendentes += max(0, $trilha['total'] - $trilha['concluidas']);
}

usort($ativas, function (array $a, array $b) use ($percentual): int {
    return $percentual($b) <=> $percentual($a);
});

$destaque = isset($ativas[0]) ? $ativas[0] : null;
$proxima = isset($ativas[1]) ? $ativas[1] : null;

$titulo_pagina = 'Painel';
$pagina_ativa = 'painel';
require __DIR__ . '/includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.4/§7.5/§7.11. */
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
                <strong class="resumo__numero"><?php echo (int) $em_andamento; ?></strong>
                <span class="resumo__rotulo">Trilhas em andamento</span>
            </li>
            <li class="resumo__cartao">
                <strong class="resumo__numero"><?php echo (int) $concluidas; ?></strong>
                <span class="resumo__rotulo">Trilhas concluídas</span>
            </li>
            <li class="resumo__cartao">
                <strong class="resumo__numero"><?php echo (int) $atividades_pendentes; ?></strong>
                <span class="resumo__rotulo">Atividades pendentes</span>
            </li>
        </ul>
    </section>

    <section class="continue" aria-labelledby="titulo-continue">
        <h2 id="titulo-continue">Continue de onde parou</h2>

        <div class="continue__grade">
            <?php if ($destaque !== null): ?>
                <?php $pct_destaque = $percentual($destaque); ?>
                <article class="cartao cartao--destaque">
                    <div class="cartao__topo">
                        <div class="cartao__badges">
                            <span class="badge badge--<?php echo e($destaque['pastel']); ?>"><?php echo e($destaque['area']); ?></span>
                        </div>
                        <span class="cartao__meta">última atividade <?php echo e($destaque['ultima']); ?></span>
                    </div>

                    <h3 class="cartao__titulo"><?php echo e($destaque['titulo']); ?></h3>
                    <p class="cartao__descricao"><?php echo e($destaque['descricao']); ?></p>

                    <p class="cartao__progresso"><?php echo e($destaque['concluidas'] . ' de ' . $destaque['total'] . ' atividades — ' . $pct_destaque . '%'); ?></p>
                    <progress
                        class="progresso<?php echo $pct_destaque >= 100 ? ' progresso--concluido' : ''; ?>"
                        value="<?php echo (int) $pct_destaque; ?>"
                        max="100"
                        aria-label="Progresso da trilha <?php echo e($destaque['titulo']); ?>"
                    ><?php echo (int) $pct_destaque; ?>%</progress>

                    <div class="cartao__acoes">
                        <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $destaque['id'])); ?>">Abrir</a>
                    </div>
                </article>
            <?php endif; ?>

            <?php if ($proxima !== null): ?>
                <?php $pct_proxima = $percentual($proxima); ?>
                <article class="cartao">
                    <div class="cartao__topo">
                        <div class="cartao__badges">
                            <span class="badge badge--<?php echo e($proxima['pastel']); ?>"><?php echo e($proxima['area']); ?></span>
                        </div>
                        <span class="cartao__meta">última atividade <?php echo e($proxima['ultima']); ?></span>
                    </div>

                    <h3 class="cartao__titulo"><?php echo e($proxima['titulo']); ?></h3>
                    <p class="cartao__descricao"><?php echo e($proxima['descricao']); ?></p>

                    <p class="cartao__progresso"><?php echo e($proxima['concluidas'] . ' de ' . $proxima['total'] . ' atividades — ' . $pct_proxima . '%'); ?></p>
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
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
