<?php
declare(strict_types=1);

/*
 * T9 — Editar trilha (DESIGN.md §7.1/§7.2, NAVEGACAO.md §4).
 *
 * Formulário visual com dados de exemplo fixos. A persistência, o token
 * CSRF e a validação no servidor entram na Fase 4 do PLANO.md; até lá, esta
 * página valida os campos preenchidos e a hierarquia dos botões.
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

$trilha = [
    'id' => 1,
    'titulo' => 'Fundamentos de Web',
    'descricao' => 'HTML, CSS e o primeiro JavaScript.',
    'area' => 'frontend',
];

$titulo_pagina = 'Editar trilha';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §7.1/§7.2. */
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
    <a class="voltar" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">← Voltar para a trilha</a>

    <div class="formulario-trilha">
        <header class="formulario-trilha__cabecalho">
            <h1 id="titulo-pagina">Editar trilha</h1>
            <p class="formulario-trilha__obrigatorio">* obrigatório</p>
        </header>

        <form class="formulario" action="editar.php" method="post" aria-labelledby="titulo-pagina">
            <input type="hidden" name="id" value="<?php echo (int) $trilha['id']; ?>">

            <div class="campo">
                <label class="campo__rotulo" for="titulo">Título *</label>
                <input
                    class="campo__controle"
                    id="titulo"
                    name="titulo"
                    type="text"
                    value="<?php echo e($trilha['titulo']); ?>"
                    minlength="3"
                    maxlength="100"
                    autocomplete="off"
                    aria-describedby="titulo-apoio"
                    required
                >
                <p class="campo__apoio" id="titulo-apoio">Entre 3 e 100 caracteres.</p>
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
                ><?php echo e($trilha['descricao']); ?></textarea>
                <p class="campo__apoio" id="descricao-apoio">Opcional. Até 500 caracteres.</p>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="area">Área</label>
                <select class="campo__controle" id="area" name="area" aria-describedby="area-apoio">
                    <option value="">Sem área definida</option>
                    <?php foreach ($areas as $valor => $rotulo): ?>
                        <option
                            value="<?php echo e($valor); ?>"
                            <?php echo $valor === $trilha['area'] ? 'selected' : ''; ?>
                        ><?php echo e($rotulo); ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="campo__apoio" id="area-apoio">Opcional. Ajuda a organizar suas trilhas.</p>
            </div>

            <div class="formulario__acoes">
                <button class="btn btn--primario" type="submit">Salvar alterações</button>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
