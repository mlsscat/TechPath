<?php
declare(strict_types=1);

/*
 * T10 — Personalizar modelo (DESIGN.md §7.1/§7.2/§7.6, NAVEGACAO.md §4).
 *
 * Tela visual com dados de exemplo fixos. A cópia real do modelo entra na
 * Fase 4 do PLANO.md; até lá, esta página valida a prévia, o aviso e o
 * campo de nome da cópia.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$modelo = [
    'id' => 'frontend-do-zero',
    'titulo' => 'Frontend do zero',
    'descricao' => 'Um caminho para criar suas primeiras páginas com HTML, CSS e JavaScript.',
    'atividades' => 8,
];

$nome_sugerido = $modelo['titulo'] . ' — minha versão';

$titulo_pagina = 'Personalizar modelo';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.1/§7.2/§7.6. */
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

    .formulario-trilha {
        width: 100%;
        max-width: 640px;
    }

    .formulario-trilha__cabecalho {
        margin-bottom: var(--esp-5);
    }

    .formulario-trilha__obrigatorio {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border: 1px solid var(--cor-pessego);
        border-radius: var(--raio-pill);
        background: var(--cor-superficie);
        color: var(--cor-texto);
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .modelo-previa {
        margin-bottom: var(--esp-4);
        padding: var(--esp-5);
        border: 1px solid var(--cor-pessego);
        border-radius: var(--raio-lg);
        background: var(--cor-pessego-claro);
    }

    .modelo-previa__titulo {
        margin-top: var(--esp-3);
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .modelo-previa__descricao {
        margin-top: var(--esp-2);
        color: var(--cor-texto);
        font-size: 0.9375rem;
        line-height: 1.6;
    }

    .modelo-previa__contagem {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        line-height: 1.5;
    }

    .alerta--modelo {
        margin-bottom: var(--esp-5);
    }

    .formulario {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
    }

    .formulario__acoes {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-2);
    }

    .formulario__acoes .btn--primario {
        width: 100%;
    }

    .formulario__acoes .btn--discreto {
        align-self: center;
    }
</style>

<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>">← Voltar para modelos</a>

    <div class="formulario-trilha">
        <header class="formulario-trilha__cabecalho">
            <h1 id="titulo-pagina">Personalizar modelo</h1>
            <p class="formulario-trilha__obrigatorio">* obrigatório</p>
        </header>

        <article class="modelo-previa" aria-labelledby="modelo-titulo">
            <span class="badge">Modelo</span>
            <h2 class="modelo-previa__titulo" id="modelo-titulo"><?php echo e($modelo['titulo']); ?></h2>
            <p class="modelo-previa__descricao"><?php echo e($modelo['descricao']); ?></p>
            <p class="modelo-previa__contagem"><?php echo (int) $modelo['atividades']; ?> atividades</p>
        </article>

        <div class="alerta alerta--info alerta--modelo" role="status">
            <span aria-hidden="true">i</span>
            <span>O modelo original não será alterado.</span>
        </div>

        <form class="formulario" action="personalizar.php" method="post" aria-labelledby="titulo-pagina">
            <input type="hidden" name="modelo" value="<?php echo e($modelo['id']); ?>">

            <div class="campo">
                <label class="campo__rotulo" for="nome">Nome da minha trilha *</label>
                <input
                    class="campo__controle"
                    id="nome"
                    name="nome"
                    type="text"
                    value="<?php echo e($nome_sugerido); ?>"
                    minlength="3"
                    maxlength="100"
                    autocomplete="off"
                    aria-describedby="nome-apoio"
                    required
                >
                <p class="campo__apoio" id="nome-apoio">Você pode mudar o nome depois.</p>
            </div>

            <div class="formulario__acoes">
                <button class="btn btn--primario" type="submit">Criar minha cópia</button>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/index.php?aba=modelos')); ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
