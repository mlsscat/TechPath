<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T3 — Áreas (DESIGN.md §7.3/§7.5, NAVEGACAO.md §4).
 *
 * Catálogo visual com dados de exemplo fixos. A ligação com o banco entra
 * na Fase 2 do PLANO.md; até lá, esta página serve para validar a grade,
 * os badges pastel e a responsividade.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$areas = [
    [
        'id' => 'frontend',
        'nome' => 'Frontend',
        'pastel' => 'rosa',
        'descricao' => 'Crie as telas e interações que as pessoas veem e usam na web.',
    ],
    [
        'id' => 'backend',
        'nome' => 'Backend',
        'pastel' => 'ceu',
        'descricao' => 'Construa a lógica, as APIs e as regras que fazem os sistemas funcionarem.',
    ],
    [
        'id' => 'dados',
        'nome' => 'Dados',
        'pastel' => 'manteiga',
        'descricao' => 'Organize, analise e transforme informações em decisões.',
    ],
    [
        'id' => 'ux-ui',
        'nome' => 'UX/UI Design',
        'pastel' => 'menta',
        'descricao' => 'Entenda as pessoas e desenhe experiências claras e acessíveis.',
    ],
    [
        'id' => 'seguranca',
        'nome' => 'Segurança',
        'pastel' => 'pessego',
        'descricao' => 'Proteja sistemas, redes e dados contra ameaças digitais.',
    ],
    [
        'id' => 'mobile',
        'nome' => 'Mobile',
        'pastel' => 'rosa',
        'descricao' => 'Desenvolva aplicativos para Android e iOS com foco em uso real.',
    ],
];

$titulo_pagina = 'Áreas';
$pagina_ativa = 'areas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.3/§7.5. */
    .areas-cabecalho {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: var(--esp-4);
        margin-bottom: var(--esp-6);
    }

    .areas-cabecalho__texto {
        max-width: 60ch;
    }

    .areas-cabecalho__subtitulo {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
    }

    .areas-cabecalho__acao {
        flex-shrink: 0;
        margin-left: auto;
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

    .cartao-area {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: var(--esp-3);
        padding: var(--esp-5);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-lg);
        background: var(--cor-superficie);
        box-shadow: var(--sombra-1);
    }

    .cartao-area__titulo {
        margin-top: var(--esp-1);
    }

    .cartao-area__descricao {
        flex: 1;
        color: var(--cor-texto-suave);
    }

    .cartao-area__acao {
        margin-top: var(--esp-2);
    }

</style>

<div class="container">
    <section aria-labelledby="titulo-areas">
        <div class="areas-cabecalho">
            <div class="areas-cabecalho__texto">
                <h1 id="titulo-areas">Áreas da tecnologia</h1>
                <p class="areas-cabecalho__subtitulo">Descubra por onde começar.</p>
            </div>
            <a class="btn btn--secundario areas-cabecalho__acao" href="<?php echo e($url('trilhas/index.php')); ?>">Minhas trilhas</a>
        </div>

        <div class="grid">
            <?php foreach ($areas as $area): ?>
                <article class="cartao-area">
                    <span class="badge badge--<?php echo e($area['pastel']); ?>"><?php echo e($area['nome']); ?></span>
                    <h3 class="cartao-area__titulo"><?php echo e($area['nome']); ?></h3>
                    <p class="cartao-area__descricao"><?php echo e($area['descricao']); ?></p>
                    <a class="btn btn--secundario cartao-area__acao" href="ver.php?id=<?php echo e(rawurlencode($area['id'])); ?>">Ver detalhes</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
