<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

/*
 * T3 — Áreas (DESIGN.md §7.3/§7.5, NAVEGACAO.md §4).
 *
 * Catálogo de áreas lido do banco, com badges pastel em rotação e
 * estado vazio quando ainda não há registros.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$erro_areas = '';
$areas = [];

try {
    $consulta = $pdo->prepare(
        'SELECT id, nome, slug, descricao FROM areas ORDER BY nome'
    );
    $consulta->execute();
    $areas = $consulta->fetchAll();
} catch (PDOException $erro) {
    error_log('Falha ao carregar áreas: ' . $erro->getMessage());
    $erro_areas = 'Não foi possível carregar as áreas. Tente novamente.';
}

$pastels = ['rosa', 'ceu', 'manteiga', 'menta', 'pessego'];

$titulo_pagina = 'Áreas';
$pagina_ativa = 'areas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela, conforme DESIGN.md §7.3/§7.5/§7.7. */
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

    .estado-vazio {
        max-width: 360px;
        margin: 0 auto;
        padding: var(--esp-7);
        text-align: center;
    }

    .estado-vazio__titulo {
        font-size: 1.25rem;
        font-weight: 700;
    }

    .estado-vazio__texto {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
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

        <?php if ($erro_areas !== ''): ?>
            <div class="alerta alerta--erro" role="alert">
                <?php echo e($erro_areas); ?>
            </div>
        <?php elseif (count($areas) === 0): ?>
            <div class="estado-vazio">
                <h2 class="estado-vazio__titulo">Nenhuma área ainda.</h2>
                <p class="estado-vazio__texto">As áreas cadastradas aparecerão aqui.</p>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($areas as $indice => $area): ?>
                    <?php $pastel = $pastels[$indice % count($pastels)]; ?>
                    <article class="cartao-area">
                        <span class="badge badge--<?php echo e($pastel); ?>"><?php echo e($area['nome']); ?></span>
                        <h3 class="cartao-area__titulo"><?php echo e($area['nome']); ?></h3>
                        <p class="cartao-area__descricao"><?php echo e($area['descricao']); ?></p>
                        <a class="btn btn--secundario cartao-area__acao" href="<?php echo e($url('areas/ver.php?id=' . (int) $area['id'])); ?>">Ver detalhes</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
