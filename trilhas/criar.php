<?php
declare(strict_types=1);

/*
 * T8 — Criar trilha (DESIGN.md §7.1/§7.2/§7.6, NAVEGACAO.md §3.4/§4).
 *
 * Formulário visual com dados de exemplo fixos. A persistência, o token
 * CSRF e a validação no servidor entram na Fase 3 do PLANO.md; até lá, esta
 * página valida o resumo de erros, os campos e a hierarquia dos botões.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$areas = [
    'frontend' => 'Frontend',
    'dados' => 'Dados',
    'ux-ui' => 'UX/UI Design',
    'backend' => 'Backend',
    'seguranca' => 'Segurança',
    'mobile' => 'Mobile',
];

$titulo_pagina = 'Criar trilha';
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

    .resumo-erros {
        margin-bottom: var(--esp-5);
    }

    .resumo-erros__conteudo {
        min-width: 0;
    }

    .resumo-erros__titulo {
        color: var(--cor-erro);
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .resumo-erros__lista {
        margin-top: var(--esp-2);
        padding-left: var(--esp-4);
        list-style: disc;
    }

    .resumo-erros__lista a {
        color: var(--cor-erro);
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .resumo-erros__lista a:hover {
        color: var(--cor-erro);
        filter: brightness(0.9);
    }

    .formulario {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
    }

    .campo__controle--textarea {
        min-height: 8rem;
        resize: vertical;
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
    <a class="voltar" href="<?php echo e($url('trilhas/index.php')); ?>">← Voltar</a>

    <div class="formulario-trilha">
        <header class="formulario-trilha__cabecalho">
            <h1 id="titulo-pagina">Criar trilha</h1>
            <p class="formulario-trilha__obrigatorio">* obrigatório</p>
        </header>

        <div
            class="alerta alerta--erro resumo-erros"
            role="alert"
            aria-labelledby="resumo-erros-titulo"
            tabindex="-1"
        >
            <span aria-hidden="true">!</span>
            <div class="resumo-erros__conteudo">
                <h2 class="resumo-erros__titulo" id="resumo-erros-titulo">Verifique os campos abaixo</h2>
                <ul class="resumo-erros__lista">
                    <li><a href="#titulo">Use pelo menos 3 caracteres no título.</a></li>
                </ul>
            </div>
        </div>

        <form class="formulario" action="criar.php" method="post" aria-labelledby="titulo-pagina" novalidate>
            <div class="campo campo--erro">
                <label class="campo__rotulo" for="titulo">Título *</label>
                <input
                    class="campo__controle"
                    id="titulo"
                    name="titulo"
                    type="text"
                    value="Oi"
                    minlength="3"
                    maxlength="100"
                    autocomplete="off"
                    required
                    aria-invalid="true"
                    aria-describedby="titulo-erro titulo-apoio"
                >
                <p class="campo__apoio" id="titulo-apoio">Entre 3 e 100 caracteres.</p>
                <p class="campo__erro" id="titulo-erro">
                    <span aria-hidden="true">!</span>
                    <span>Use pelo menos 3 caracteres no título.</span>
                </p>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="descricao">Descrição</label>
                <textarea
                    class="campo__controle campo__controle--textarea"
                    id="descricao"
                    name="descricao"
                    rows="4"
                    maxlength="500"
                    aria-describedby="descricao-apoio"
                >Quero organizar meus primeiros passos em HTML, CSS e JavaScript.</textarea>
                <p class="campo__apoio" id="descricao-apoio">Opcional. Até 500 caracteres.</p>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="area">Área</label>
                <select class="campo__controle" id="area" name="area" aria-describedby="area-apoio">
                    <option value="">Sem área definida</option>
                    <?php foreach ($areas as $valor => $rotulo): ?>
                        <option value="<?php echo e($valor); ?>"><?php echo e($rotulo); ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="campo__apoio" id="area-apoio">Opcional. Ajuda a organizar suas trilhas.</p>
            </div>

            <div class="formulario__acoes">
                <button class="btn btn--primario" type="submit">Criar trilha</button>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/index.php')); ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
