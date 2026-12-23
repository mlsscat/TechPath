<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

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
            <?php echo csrf_campo(); ?>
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
