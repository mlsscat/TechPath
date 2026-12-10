<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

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

<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">← Voltar para a trilha</a>

    <div class="formulario-trilha">
        <header class="formulario-trilha__cabecalho">
            <h1 id="titulo-pagina">Editar trilha</h1>
            <p class="formulario-trilha__obrigatorio">* obrigatório</p>
        </header>

        <form class="formulario needs-validation" action="editar.php" method="post" data-sem-post="true" aria-labelledby="titulo-pagina" novalidate>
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
                    aria-describedby="titulo-apoio titulo-erro"
                    required
                >
                <p class="campo__apoio" id="titulo-apoio">Entre 3 e 100 caracteres.</p>
                <span class="error-message" id="titulo-erro">O título precisa ter entre 3 e 100 caracteres.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="descricao">Descrição</label>
                <textarea
                    class="campo__controle campo__controle--textarea"
                    id="descricao"
                    name="descricao"
                    rows="4"
                    maxlength="500"
                    aria-describedby="descricao-apoio descricao-erro"
                ><?php echo e($trilha['descricao']); ?></textarea>
                <p class="campo__apoio" id="descricao-apoio">Opcional. Até 500 caracteres.</p>
                <span class="error-message" id="descricao-erro">Máximo de 500 caracteres.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="area">Área</label>
                <select class="campo__controle" id="area" name="area" aria-describedby="area-apoio">
                    <option value="" <?php echo $trilha['area'] === '' ? 'selected' : ''; ?>>Sem área</option>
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
