<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T6 — Minhas trilhas (DESIGN.md §7.4/§7.5/§7.11, NAVEGACAO.md §4).
 *
 * Lista visual com dados de exemplo fixos. A persistência entra na Fase 3
 * do PLANO.md; até lá, esta página valida as abas, a grade de cartões, o
 * destaque de progresso e as ações de cada trilha. O diálogo de confirmação
 * já abre com o nome correto, mas ainda não exclui: o POST e o token CSRF
 * entram junto com a persistência (Fase 3).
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

                        <div class="cartao__excluir">
                            <button
                                class="btn btn--perigo btn--compacto"
                                type="button"
                                data-excluir-trilha
                                data-id="<?php echo (int) $trilha['id']; ?>"
                                data-trilha-nome="<?php echo e($trilha['titulo']); ?>"
                            >Excluir</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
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
                <button class="btn btn--perigo" type="button" data-confirmar-exclusao>Excluir</button>
            </div>
        </div>
    </form>
</dialog>

<?php require __DIR__ . '/../includes/footer.php'; ?>
