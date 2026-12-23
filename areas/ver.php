<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Area.php';

/*
 * T4 — Detalhe da área (DESIGN.md §4/§7.5, NAVEGACAO.md §4).
 *
 * Lê a área do banco pelo id recebido na URL e exibe o conteúdo
 * cadastrado. Id ausente ou inexistente resulta no estado
 * "Área não encontrada" com HTTP 404.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$area = null;
$erro_area = '';

if ($id === false || $id === null || $id <= 0) {
    http_response_code(404);
} else {
    try {
        $area = Area::buscar_por_id($id);

        if ($area === null) {
            http_response_code(404);
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar área: ' . $erro->getMessage());
        http_response_code(500);
        $erro_area = 'Não foi possível carregar a área. Tente novamente.';
    }
}

$pastels = ['rosa', 'ceu', 'manteiga', 'menta', 'pessego'];
$pastel_por_slug = [
    'frontend' => 'rosa',
    'backend' => 'ceu',
    'dados' => 'manteiga',
    'design' => 'menta',
    'ux-ui' => 'menta',
    'seguranca' => 'pessego',
    'mobile' => 'rosa',
];

$pastel = 'rosa';

if ($area !== null) {
    $slug_area = (string) $area['slug'];

    if (isset($pastel_por_slug[$slug_area])) {
        $pastel = $pastel_por_slug[$slug_area];
    } else {
        $indice_pastel = ((int) $area['id'] - 1) % count($pastels);
        $pastel = $pastels[$indice_pastel];
    }
}

$titulo_pagina = $area !== null ? $area['nome'] : 'Área não encontrada';
$pagina_ativa = 'areas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela, conforme DESIGN.md §4/§7.5. */
    .voltar {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: var(--esp-4);
        color: var(--cor-texto-suave);
        font-weight: 600;
    }

    .voltar:hover {
        color: var(--cor-primaria);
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

    .detalhe-area__cabecalho {
        max-width: 68ch;
        margin-bottom: var(--esp-6);
    }

    .detalhe-area__titulo {
        margin-top: var(--esp-3);
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .detalhe-area__resumo {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
        font-size: 1.125rem;
    }

    .detalhe-area__conteudo,
    .detalhe-area__cta {
        max-width: 68ch;
    }

    .detalhe-area__secao + .detalhe-area__secao {
        margin-top: var(--esp-6);
    }

    .detalhe-area__secao p {
        margin-top: var(--esp-3);
    }

    .detalhe-area__secao ul,
    .detalhe-area__secao ol {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-3);
        padding-left: var(--esp-5);
        list-style-position: outside;
    }

    .detalhe-area__secao ul {
        list-style-type: disc;
    }

    .detalhe-area__secao ol {
        list-style-type: decimal;
    }

    .detalhe-area__secao li::marker {
        color: var(--cor-primaria);
        font-weight: 700;
    }

    .detalhe-area__cta {
        margin-top: var(--esp-7);
    }

    .detalhe-area__cta .btn {
        width: 100%;
    }

    .estado-vazio {
        max-width: 360px;
        margin-inline: auto;
        padding: var(--esp-7) var(--esp-4);
        text-align: center;
    }

    .estado-vazio__texto {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
    }

    .estado-vazio__acao {
        margin-top: var(--esp-5);
    }

    @media (min-width: 768px) {
        .detalhe-area__titulo {
            font-size: 2.5rem;
        }
    }
</style>

<div class="container">
    <?php if ($erro_area !== ''): ?>
        <section class="estado-vazio" aria-labelledby="titulo-erro-area">
            <h1 id="titulo-erro-area">Não foi possível carregar a área</h1>
            <p class="estado-vazio__texto"><?php echo e($erro_area); ?></p>
            <a class="btn btn--primario estado-vazio__acao" href="index.php">Ver todas as áreas</a>
        </section>
    <?php elseif ($area === null): ?>
        <section class="estado-vazio" aria-labelledby="titulo-area-nao-encontrada">
            <h1 id="titulo-area-nao-encontrada">Área não encontrada</h1>
            <p class="estado-vazio__texto">Esta área não existe ou o endereço está incompleto.</p>
            <a class="btn btn--primario estado-vazio__acao" href="index.php">Ver todas as áreas</a>
        </section>
    <?php else: ?>
        <a class="voltar" href="index.php">← Voltar para áreas</a>

        <article class="detalhe-area" aria-labelledby="titulo-area">
            <header class="detalhe-area__cabecalho">
                <span class="badge badge--<?php echo e($pastel); ?>"><?php echo e($area['nome']); ?></span>
                <h1 class="detalhe-area__titulo" id="titulo-area"><?php echo e($area['nome']); ?></h1>
                <p class="detalhe-area__resumo"><?php echo e($area['descricao']); ?></p>
            </header>

            <div class="detalhe-area__conteudo">
                <?php
                $secoes_area = [
                    [
                        'campo' => 'o_que_e',
                        'id' => 'secao-o-que-e',
                        'titulo' => 'O que é',
                    ],
                    [
                        'campo' => 'onde_atuar',
                        'id' => 'secao-onde-atuar',
                        'titulo' => 'Onde atuar',
                    ],
                    [
                        'campo' => 'conhecimentos',
                        'id' => 'secao-conhecimentos',
                        'titulo' => 'Conhecimentos',
                    ],
                    [
                        'campo' => 'exemplos_praticos',
                        'id' => 'secao-exemplos-praticos',
                        'titulo' => 'Exemplos práticos',
                    ],
                    [
                        'campo' => 'por_onde_comecar',
                        'id' => 'secao-por-onde-comecar',
                        'titulo' => 'Por onde começar',
                    ],
                ];
                ?>
                <?php foreach ($secoes_area as $secao_area): ?>
                    <?php
                    $texto_secao = isset($area[$secao_area['campo']])
                        ? trim((string) $area[$secao_area['campo']])
                        : '';

                    if ($texto_secao === '') {
                        continue;
                    }

                    $paragrafos = preg_split('/\R{2,}/', $texto_secao);

                    if ($paragrafos === false) {
                        $paragrafos = [$texto_secao];
                    }
                    ?>
                    <section class="detalhe-area__secao" aria-labelledby="<?php echo e($secao_area['id']); ?>">
                        <h2 id="<?php echo e($secao_area['id']); ?>"><?php echo e($secao_area['titulo']); ?></h2>
                        <?php foreach ($paragrafos as $paragrafo): ?>
                            <?php if (trim($paragrafo) !== ''): ?>
                                <p><?php echo e(trim($paragrafo)); ?></p>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endforeach; ?>
            </div>

            <div class="detalhe-area__cta">
                <a class="btn btn--primario" href="<?php echo e($url('trilhas/criar.php?area_id=' . (int) $area['id'])); ?>">Criar trilha nesta área</a>
            </div>
        </article>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
