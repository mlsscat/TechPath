<?php
declare(strict_types=1);

/*
 * T6 — Minhas trilhas (DESIGN.md §7.4/§7.5/§7.11, NAVEGACAO.md §4).
 *
 * Lista visual com dados de exemplo fixos. A persistência entra na Fase 3
 * do PLANO.md; até lá, esta página valida as abas, a grade de cartões, o
 * destaque de progresso e as ações de cada trilha. A confirmação e o token
 * CSRF do botão "Excluir" entram junto com a persistência.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$aba = isset($_GET['aba']) ? (string) $_GET['aba'] : 'minhas';
if ($aba !== 'modelos') {
    $aba = 'minhas';
}

$trilhas = [
    [
        'id' => 1,
        'titulo' => 'Fundamentos de Web',
        'area' => 'Frontend',
        'pastel' => 'rosa',
        'descricao' => 'HTML, CSS e o primeiro JavaScript.',
        'concluidas' => 6,
        'total' => 8,
        'meta' => 'última atividade há 2 dias',
        'destaque' => true,
    ],
    [
        'id' => 2,
        'titulo' => 'Lógica com Python',
        'area' => 'Dados',
        'pastel' => 'manteiga',
        'descricao' => 'Variáveis, condições e repetições na prática.',
        'concluidas' => 2,
        'total' => 5,
        'meta' => 'última atividade há 5 dias',
        'destaque' => false,
    ],
    [
        'id' => 3,
        'titulo' => 'Design de Interfaces',
        'area' => 'UX/UI Design',
        'pastel' => 'menta',
        'descricao' => 'Hierarquia, tipografia e testes de usabilidade.',
        'concluidas' => 4,
        'total' => 4,
        'meta' => 'concluída há 1 semana',
        'destaque' => false,
    ],
    [
        'id' => 4,
        'titulo' => 'Introdução ao Backend',
        'area' => 'Backend',
        'pastel' => 'ceu',
        'descricao' => 'Servidor, banco de dados e primeiras APIs.',
        'concluidas' => 0,
        'total' => 6,
        'meta' => 'última atividade há 2 semanas',
        'destaque' => false,
    ],
];

$modelos = [
    [
        'id' => 'frontend-do-zero',
        'titulo' => 'Frontend do zero',
        'area' => 'Frontend',
        'pastel' => 'rosa',
        'descricao' => 'Um caminho para criar suas primeiras páginas com HTML, CSS e JavaScript.',
        'atividades' => 8,
    ],
    [
        'id' => 'primeiros-passos-em-dados',
        'titulo' => 'Primeiros passos em Dados',
        'area' => 'Dados',
        'pastel' => 'manteiga',
        'descricao' => 'Planilhas, SQL e leitura de gráficos para começar a analisar informações.',
        'atividades' => 6,
    ],
    [
        'id' => 'ux-para-iniciantes',
        'titulo' => 'UX para iniciantes',
        'area' => 'UX/UI Design',
        'pastel' => 'menta',
        'descricao' => 'Pesquisa, fluxos e protótipos para desenhar experiências claras.',
        'atividades' => 5,
    ],
];

$percentual = function (array $trilha): int {
    if ($trilha['total'] <= 0) {
        return 0;
    }

    $valor = (int) round(($trilha['concluidas'] / $trilha['total']) * 100);

    return max(0, min(100, $valor));
};

$titulo_pagina = 'Minhas trilhas';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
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

    .trilhas__cabecalho {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
        margin-bottom: var(--esp-5);
    }

    .trilhas__criar {
        width: 100%;
    }

    .abas {
        display: flex;
        gap: var(--esp-1);
        margin-bottom: var(--esp-5);
        border-bottom: 1px solid var(--cor-borda);
    }

    .abas__item {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding-inline: var(--esp-3);
        border-bottom: 2px solid transparent;
        color: var(--cor-texto-suave);
        font-size: 0.9375rem;
        font-weight: 600;
    }

    .abas__item:hover {
        color: var(--cor-primaria);
    }

    .abas__item--ativo,
    .abas__item[aria-current="page"] {
        border-bottom-color: var(--cor-primaria);
        color: var(--cor-primaria);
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

    .cartao__acoes-principais {
        display: flex;
        flex-wrap: wrap;
        gap: var(--esp-2);
    }

    .cartao__excluir {
        margin-left: auto;
        padding-left: var(--esp-3);
        border-left: 1px solid var(--cor-borda-forte);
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

    .badge--concluida {
        background: var(--cor-conquista-clara);
        color: var(--cor-conquista);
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
        .trilhas__cabecalho {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .trilhas__criar {
            width: auto;
        }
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

    <?php if ($aba === 'modelos'): ?>
        <h2 class="visualmente-oculto">Modelos de trilha</h2>

        <div class="grid">
            <?php foreach ($modelos as $modelo): ?>
                <article class="cartao">
                    <div class="cartao__topo">
                        <div class="cartao__badges">
                            <span class="badge badge--<?php echo e($modelo['pastel']); ?>"><?php echo e($modelo['area']); ?></span>
                        </div>
                        <span class="cartao__meta"><?php echo (int) $modelo['atividades']; ?> atividades</span>
                    </div>

                    <h3 class="cartao__titulo"><?php echo e($modelo['titulo']); ?></h3>
                    <p class="cartao__descricao"><?php echo e($modelo['descricao']); ?></p>

                    <div class="cartao__acoes">
                        <div class="cartao__acoes-principais">
                            <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/personalizar.php?modelo=' . rawurlencode($modelo['id']))); ?>">Personalizar</a>
                            <a class="btn btn--discreto btn--compacto" href="<?php echo e($url('trilhas/ver.php?modelo=' . rawurlencode($modelo['id']))); ?>">Ver</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <h2 class="visualmente-oculto">Suas trilhas</h2>

        <div class="grid">
            <?php foreach ($trilhas as $trilha): ?>
                <?php
                $pct = $percentual($trilha);
                $concluida = $pct >= 100;
                $classes = 'cartao';
                if (!empty($trilha['destaque'])) {
                    $classes .= ' cartao--destaque';
                }
                ?>
                <article class="<?php echo e($classes); ?>">
                    <div class="cartao__topo">
                        <div class="cartao__badges">
                            <span class="badge badge--<?php echo e($trilha['pastel']); ?>"><?php echo e($trilha['area']); ?></span>
                            <?php if ($concluida): ?>
                                <span class="badge badge--concluida">Concluída</span>
                            <?php endif; ?>
                        </div>
                        <span class="cartao__meta"><?php echo e($trilha['meta']); ?></span>
                    </div>

                    <h3 class="cartao__titulo"><?php echo e($trilha['titulo']); ?></h3>
                    <p class="cartao__descricao"><?php echo e($trilha['descricao']); ?></p>

                    <p class="cartao__progresso"><?php echo e($trilha['concluidas'] . ' de ' . $trilha['total'] . ' atividades — ' . $pct . '%'); ?></p>
                    <progress
                        class="progresso<?php echo $concluida ? ' progresso--concluido' : ''; ?>"
                        value="<?php echo (int) $pct; ?>"
                        max="100"
                        aria-label="Progresso da trilha <?php echo e($trilha['titulo']); ?>"
                    ><?php echo (int) $pct; ?>%</progress>

                    <div class="cartao__acoes">
                        <div class="cartao__acoes-principais">
                            <a class="btn btn--secundario btn--compacto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">Abrir</a>
                            <a class="btn btn--discreto btn--compacto" href="<?php echo e($url('trilhas/editar.php?id=' . (int) $trilha['id'])); ?>">Editar</a>
                        </div>

                        <form class="cartao__excluir" action="<?php echo e($url('trilhas/excluir.php')); ?>" method="post">
                            <input type="hidden" name="id" value="<?php echo (int) $trilha['id']; ?>">
                            <button class="btn btn--perigo btn--compacto" type="submit">Excluir</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
