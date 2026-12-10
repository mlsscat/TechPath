<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T11 — Criar atividade (DESIGN.md §7.1/§7.2, NAVEGACAO.md §4).
 *
 * Formulário visual com dados de exemplo fixos. A gravação entra na Fase 4
 * do PLANO.md; até lá, esta página valida a estrutura dos campos, a
 * mensagem de erro reservada para o link e a hierarquia dos botões.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$trilha_id = 1;

$titulo_pagina = 'Adicionar atividade';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.1/§7.2. */
    .voltar {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: var(--esp-2);
        color: var(--cor-texto-suave);
        font-weight: 600;
    }

    .voltar:hover {
        color: var(--cor-primaria);
    }

    .formulario {
        max-width: 640px;
    }

    .formulario__obrigatorio {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .formulario__form {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
        margin-top: var(--esp-5);
    }

    .formulario__acoes {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-2);
    }

    .formulario__botao {
        width: 100%;
    }

    /* Reserva a linha da mensagem de erro do link sem deslocar o formulário. */
    .campo__erro:empty {
        min-height: 1.3125rem;
    }

    @media (min-width: 640px) {
        .formulario__acoes {
            flex-direction: row;
            align-items: center;
        }

        .formulario__botao {
            width: auto;
        }
    }
</style>

<div class="container">
    <div class="formulario">
        <a class="voltar" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">← Voltar para a trilha</a>

        <h1>Adicionar atividade</h1>
        <p class="formulario__obrigatorio">* obrigatório</p>

        <form class="formulario__form needs-validation" action="<?php echo e($url('atividades/criar.php')); ?>" method="post" data-sem-post="true" novalidate>
            <input type="hidden" name="trilha" value="<?php echo (int) $trilha_id; ?>">

            <div class="campo">
                <label class="campo__rotulo" for="titulo">Título *</label>
                <input
                    class="campo__controle"
                    id="titulo"
                    name="titulo"
                    type="text"
                    minlength="3"
                    maxlength="120"
                    placeholder="Ex.: Explorar o DOM"
                    aria-describedby="titulo-apoio titulo-erro"
                    required
                >
                <p class="campo__apoio" id="titulo-apoio">Entre 3 e 120 caracteres.</p>
                <span class="error-message" id="titulo-erro">O título precisa ter entre 3 e 120 caracteres.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="link_material">Link do material</label>
                <input
                    class="campo__controle"
                    id="link_material"
                    name="link_material"
                    type="url"
                    pattern="https?://.+"
                    placeholder="https://"
                    aria-describedby="link-ajuda link-erro"
                >
                <p class="campo__apoio" id="link-ajuda">Opcional. Comece com http:// ou https://.</p>
                <span class="error-message" id="link-erro">Informe um link começando com http:// ou https://</span>
            </div>

            <div class="formulario__acoes">
                <button class="btn btn--primario formulario__botao" type="submit">Adicionar atividade</button>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
