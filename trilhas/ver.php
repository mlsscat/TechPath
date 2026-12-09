<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T7 — Detalhe da trilha (DESIGN.md §7.4/§7.5/§7.12/§7.13/§7.14/§7.19,
 * NAVEGACAO.md §4).
 *
 * Tela visual com dados de exemplo fixos. A persistência entra na Fase 4 do
 * PLANO.md; até lá, esta página valida o cabeçalho de progresso, o caminho
 * com marcadores, as ações por atividade e o selo de origem por IA. A
 * confirmação e o token CSRF das ações entram junto com a persistência.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$trilha = [
    'id' => 1,
    'titulo' => 'Fundamentos de Web',
    'area' => 'Frontend',
    'pastel' => 'rosa',
    'descricao' => 'HTML, CSS e o primeiro JavaScript para construir suas primeiras páginas com clareza.',
];

$atividades = [
    [
        'id' => 11,
        'titulo' => 'HTML básico',
        'material' => 'https://developer.mozilla.org/pt-BR/docs/Web/HTML',
        'status' => 'concluida',
        'origem_ia' => false,
    ],
    [
        'id' => 12,
        'titulo' => 'CSS: layout e responsividade',
        'material' => 'https://developer.mozilla.org/pt-BR/docs/Web/CSS',
        'status' => 'concluida',
        'origem_ia' => false,
    ],
    [
        'id' => 13,
        'titulo' => 'Lógica com JavaScript',
        'material' => 'https://developer.mozilla.org/pt-BR/docs/Web/JavaScript',
        'status' => 'concluida',
        'origem_ia' => false,
    ],
    [
        'id' => 14,
        'titulo' => 'JavaScript: DOM',
        'material' => '',
        'status' => 'pendente',
        'origem_ia' => false,
    ],
    [
        'id' => 15,
        'titulo' => 'Publicar seu primeiro site',
        'material' => 'https://pages.github.com/',
        'status' => 'pendente',
        'origem_ia' => true,
    ],
    [
        'id' => 16,
        'titulo' => 'Formulários e validação',
        'material' => 'https://developer.mozilla.org/pt-BR/docs/Learn/Forms',
        'status' => 'pendente',
        'origem_ia' => false,
    ],
    [
        'id' => 17,
        'titulo' => 'Consumo de APIs',
        'material' => 'https://developer.mozilla.org/pt-BR/docs/Web/API/Fetch_API',
        'status' => 'pendente',
        'origem_ia' => false,
    ],
    [
        'id' => 18,
        'titulo' => 'Projeto final',
        'material' => '',
        'status' => 'pendente',
        'origem_ia' => false,
    ],
];

$total = count($atividades);
$concluidas = 0;
$proxima_id = null;

foreach ($atividades as $atividade) {
    if ($atividade['status'] === 'concluida') {
        $concluidas++;
    } elseif ($proxima_id === null) {
        $proxima_id = $atividade['id'];
    }
}

$percentual = $total > 0 ? (int) round(($concluidas / $total) * 100) : 0;
$percentual = max(0, min(100, $percentual));

$titulo_pagina = $trilha['titulo'];
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.4/§7.12/§7.13/§7.19. */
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

    .voltar {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: var(--esp-3);
        color: var(--cor-texto-suave);
        font-weight: 600;
    }

    .voltar:hover {
        color: var(--cor-primaria);
    }

    .alerta--flash {
        margin-bottom: var(--esp-5);
    }

    .detalhe-trilha__cabecalho {
        max-width: 68ch;
    }

    .detalhe-trilha__titulo {
        margin-top: var(--esp-3);
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .detalhe-trilha__descricao {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
        font-size: 1.0625rem;
    }

    .detalhe-trilha__progresso {
        margin-top: var(--esp-5);
    }

    .progresso__texto {
        margin-bottom: var(--esp-2);
        font-size: 1.0625rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1.4;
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

    .detalhe-trilha__adicionar {
        width: 100%;
        margin-top: var(--esp-4);
    }

    .momento {
        display: flex;
        align-items: flex-start;
        gap: var(--esp-2);
        margin-top: var(--esp-4);
        padding: var(--esp-3) var(--esp-4);
        border-radius: var(--raio-md);
        background: var(--cor-conquista-clara);
        color: var(--cor-conquista);
        font-size: 0.9375rem;
        font-weight: 600;
        line-height: 1.5;
    }

    .caminho {
        margin-top: var(--esp-5);
    }

    .item-lista {
        display: grid;
        grid-template-columns: 20px minmax(0, 1fr);
        column-gap: var(--esp-4);
        border-radius: var(--raio-sm);
    }

    .item-lista:hover {
        background: var(--cor-destaque-suave);
    }

    .item-lista__corpo {
        min-width: 0;
        padding-bottom: var(--esp-4);
        border-bottom: 1px solid var(--cor-borda);
    }

    .caminho__item:last-child .item-lista__corpo {
        padding-bottom: var(--esp-2);
        border-bottom: 0;
    }

    .caminho__marcador {
        position: relative;
        display: flex;
        justify-content: center;
        padding-top: 0.1rem;
    }

    .caminho__marcador::before {
        z-index: 1;
        width: 20px;
        height: 20px;
        border: 2px solid var(--cor-borda-forte);
        border-radius: 50%;
        background: var(--cor-superficie);
        content: "";
    }

    .caminho__marcador::after {
        position: absolute;
        top: calc(0.1rem + 20px);
        bottom: 0;
        width: 2px;
        background: var(--cor-borda-forte);
        content: "";
    }

    .caminho__item:last-child .caminho__marcador::after {
        display: none;
    }

    .caminho__item--concluida .caminho__marcador::before {
        border-color: var(--cor-conquista);
        background: var(--cor-conquista);
    }

    .caminho__item--concluida .caminho__marcador::after {
        background: var(--cor-conquista);
    }

    /* Próxima etapa: meio preenchido em rosa; o teal fica reservado à conclusão. */
    .caminho__item--proxima .caminho__marcador::before {
        border-color: var(--cor-primaria);
        background: linear-gradient(90deg, var(--cor-primaria) 50%, var(--cor-superficie) 50%);
    }

    .item-lista__titulo-linha {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--esp-2);
    }

    .item-lista__titulo {
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .item-lista__status {
        margin-left: auto;
    }

    .item-lista__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--esp-1);
        margin-top: var(--esp-1);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .item-lista__meta a,
    .item-lista__estado--proxima {
        color: var(--cor-primaria);
        font-weight: 600;
    }

    .item-lista__meta a:hover {
        color: var(--cor-primaria-escura);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .item-lista__acoes {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--esp-2);
        margin-top: var(--esp-2);
    }

    .item-lista__acoes form {
        display: inline-flex;
        margin: 0;
    }

    .btn--compacto {
        min-height: 44px;
        padding-inline: var(--esp-3);
        font-size: 0.875rem;
    }

    .item-lista__excluir {
        margin-left: auto;
        padding-left: var(--esp-3);
        border-left: 1px solid var(--cor-borda-forte);
        border-radius: 0;
        color: var(--cor-erro);
    }

    .item-lista__excluir:hover {
        background: var(--cor-erro-clara);
        color: var(--cor-erro);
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

    .badge--concluida {
        background: var(--cor-conquista-clara);
        color: var(--cor-conquista);
    }

    .badge--pendente {
        background: var(--cor-aviso-clara);
        color: var(--cor-aviso);
    }

    /* Lavanda é exclusiva do selo de origem por IA (DESIGN.md §7.19). */
    .origem-ia {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: var(--raio-pill);
        background: var(--cor-ia-clara);
        color: var(--cor-ia);
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .detalhe-trilha__acoes {
        margin-top: var(--esp-6);
    }

    .acoes-trilha {
        display: flex;
        flex-direction: column;
        gap: var(--esp-3);
    }

    .acoes-trilha .btn {
        width: 100%;
    }

    .acoes-trilha__perigo {
        margin-top: var(--esp-3);
        padding-top: var(--esp-4);
        border-top: 1px solid var(--cor-borda-forte);
    }

    .acoes-trilha__perigo .btn {
        width: 100%;
    }

    @media (min-width: 768px) {
        .detalhe-trilha__titulo {
            font-size: 2.5rem;
        }
    }

    @media (min-width: 1024px) {
        .detalhe-trilha {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: var(--esp-6);
            align-items: start;
        }

        .detalhe-trilha__acoes {
            margin-top: 0;
            padding: var(--esp-5);
            border: 1px solid var(--cor-borda);
            border-radius: var(--raio-lg);
            background: var(--cor-superficie);
        }
    }
</style>

<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/index.php')); ?>">← Trilhas</a>

    <div class="alerta alerta--sucesso alerta--flash" role="status">
        <span aria-hidden="true">✓</span>
        <span>Progresso atualizado.</span>
    </div>

    <article class="detalhe-trilha" aria-labelledby="titulo-trilha">
        <div class="detalhe-trilha__principal">
            <header class="detalhe-trilha__cabecalho">
                <span class="badge badge--<?php echo e($trilha['pastel']); ?>"><?php echo e($trilha['area']); ?></span>
                <h1 class="detalhe-trilha__titulo" id="titulo-trilha"><?php echo e($trilha['titulo']); ?></h1>
                <p class="detalhe-trilha__descricao"><?php echo e($trilha['descricao']); ?></p>
            </header>

            <div class="detalhe-trilha__progresso">
                <p class="progresso__texto"><?php echo e($concluidas . ' de ' . $total . ' concluídas — ' . $percentual . '%'); ?></p>
                <progress
                    class="progresso<?php echo $percentual >= 100 ? ' progresso--concluido' : ''; ?>"
                    value="<?php echo (int) $percentual; ?>"
                    max="100"
                    aria-label="Progresso da trilha <?php echo e($trilha['titulo']); ?>"
                ><?php echo (int) $percentual; ?>%</progress>
            </div>

            <?php if ($total > 0 && $concluidas >= $total): ?>
                <section class="momento" role="status" aria-labelledby="momento-trilha">
                    <span aria-hidden="true">✓</span>
                    <p id="momento-trilha">Trilha concluída. Você terminou <strong><?php echo e($trilha['titulo']); ?></strong>.</p>
                </section>
            <?php endif; ?>

            <a class="btn btn--primario detalhe-trilha__adicionar" href="<?php echo e($url('atividades/criar.php?trilha=' . (int) $trilha['id'])); ?>">Adicionar atividade</a>

            <h2 class="visualmente-oculto">Atividades da trilha</h2>

            <ul class="caminho" role="list">
                <?php foreach ($atividades as $atividade): ?>
                    <?php
                    $concluida = $atividade['status'] === 'concluida';
                    $proxima = !$concluida && $atividade['id'] === $proxima_id;
                    $classes = 'item-lista caminho__item';

                    if ($concluida) {
                        $classes .= ' caminho__item--concluida';
                    } elseif ($proxima) {
                        $classes .= ' caminho__item--proxima';
                    }
                    ?>
                    <li class="<?php echo e($classes); ?>" role="listitem">
                        <span class="caminho__marcador" aria-hidden="true"></span>

                        <div class="item-lista__corpo">
                            <div class="item-lista__titulo-linha">
                                <h3 class="item-lista__titulo"><?php echo e($atividade['titulo']); ?></h3>

                                <?php if (!empty($atividade['origem_ia'])): ?>
                                    <span class="origem-ia" aria-label="Sugerida por IA">IA</span>
                                <?php endif; ?>

                                <span class="badge <?php echo $concluida ? 'badge--concluida' : 'badge--pendente'; ?> item-lista__status"><?php echo $concluida ? 'Concluída' : 'Pendente'; ?></span>
                            </div>

                            <p class="item-lista__meta">
                                <?php if ($concluida): ?>
                                    <span>Concluída</span>
                                <?php elseif ($proxima): ?>
                                    <span class="item-lista__estado--proxima">Próxima</span>
                                <?php else: ?>
                                    <span>Pendente</span>
                                <?php endif; ?>
                                <span aria-hidden="true">·</span>
                                <?php if ($atividade['material'] !== ''): ?>
                                    <a href="<?php echo e($atividade['material']); ?>">material ↗</a>
                                <?php else: ?>
                                    <span>adicionar material</span>
                                <?php endif; ?>
                            </p>

                            <div class="item-lista__acoes">
                                <form action="<?php echo e($url('atividades/concluir.php')); ?>" method="post">
                                    <input type="hidden" name="id" value="<?php echo (int) $atividade['id']; ?>">
                                    <button class="btn btn--discreto btn--compacto" type="submit"><?php echo $concluida ? 'Reabrir' : 'Concluir'; ?></button>
                                </form>

                                <a class="btn btn--discreto btn--compacto" href="<?php echo e($url('atividades/editar.php?id=' . (int) $atividade['id'])); ?>">Editar</a>

                                <form action="<?php echo e($url('atividades/excluir.php')); ?>" method="post">
                                    <input type="hidden" name="id" value="<?php echo (int) $atividade['id']; ?>">
                                    <button class="btn btn--discreto btn--compacto item-lista__excluir" type="submit">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <aside class="detalhe-trilha__acoes" aria-labelledby="titulo-acoes-trilha">
            <h2 class="visualmente-oculto" id="titulo-acoes-trilha">Ações da trilha</h2>

            <div class="acoes-trilha">
                <a class="btn btn--secundario" href="<?php echo e($url('trilhas/editar.php?id=' . (int) $trilha['id'])); ?>">Editar trilha</a>
                <a class="btn btn--secundario" href="<?php echo e($url('ia/solicitar.php?trilha=' . (int) $trilha['id'])); ?>">Sugerir com IA</a>

                <form class="acoes-trilha__perigo" action="<?php echo e($url('trilhas/excluir.php')); ?>" method="post">
                    <input type="hidden" name="id" value="<?php echo (int) $trilha['id']; ?>">
                    <button class="btn btn--perigo" type="submit">Excluir trilha</button>
                </form>
            </div>
        </aside>
    </article>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
