<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T14 — Revisar sugestões (DESIGN.md §7.15/§7.16, NAVEGACAO.md §4).
 *
 * Tela visual com sugestões de exemplo fixas. Nada é gravado: a aprovação
 * real entra na Fase 6 do PLANO.md. O JS mantém o contador, o estado
 * selecionado (cor + ✓ + texto) e o botão primário desabilitado com zero.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$trilha_id = 1;

$sugestoes = [
    [
        'id' => 1,
        'titulo' => 'Introdução ao HTML semântico',
        'descricao' => 'Estruture páginas com header, main, nav e footer — a base de tudo.',
    ],
    [
        'id' => 2,
        'titulo' => 'Estilização com CSS Grid',
        'descricao' => 'Organize layouts em duas dimensões sem hacks, depois do Flexbox.',
    ],
    [
        'id' => 3,
        'titulo' => 'JavaScript: eventos e DOM',
        'descricao' => 'Responda a cliques e formulários manipulando a página com segurança.',
    ],
    [
        'id' => 4,
        'titulo' => 'Publicar seu primeiro site',
        'descricao' => 'Coloque o projeto no ar com GitHub Pages e compartilhe o link.',
    ],
];

$total_sugestoes = count($sugestoes);

$titulo_pagina = 'Revisar sugestões';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">← Voltar</a>

    <div class="revisao-ia">
        <header class="revisao-ia__cabecalho">
            <h1>Revisar sugestões</h1>
            <p class="revisao-ia__subtitulo">Só entra na trilha o que você marcar.</p>
        </header>

        <form
            action="<?php echo e($url('ia/revisar.php?trilha=' . (int) $trilha_id)); ?>"
            method="post"
        >
            <?php echo csrf_campo(); ?>
            <div class="sugestoes__barra">
                <p class="sugestoes__contagem" id="sugestoes-contagem" role="status" aria-live="polite">
                    <strong id="sugestoes-selecionadas">0</strong>
                    de <span id="sugestoes-total"><?php echo (int) $total_sugestoes; ?></span> selecionadas
                </p>

                <button class="btn btn--discreto" type="button" id="selecionar-todas">Selecionar todas</button>
            </div>

            <ul class="sugestoes__lista" id="lista-sugestoes" role="list">
                <?php foreach ($sugestoes as $sugestao): ?>
                    <?php $id_campo = 'sugestao-' . (int) $sugestao['id']; ?>
                    <li>
                        <label class="sugestao" for="<?php echo e($id_campo); ?>">
                            <span class="sugestao__marcador">
                                <input
                                    class="sugestao__checkbox"
                                    type="checkbox"
                                    id="<?php echo e($id_campo); ?>"
                                    name="sugestoes[]"
                                    value="<?php echo (int) $sugestao['id']; ?>"
                                    aria-label="Selecionar sugestão: <?php echo e($sugestao['titulo']); ?>"
                                >
                            </span>

                            <span class="sugestao__conteudo">
                                <span class="sugestao__badge">Sugestão IA</span>
                                <span class="sugestao__titulo">
                                    <?php echo e($sugestao['titulo']); ?>
                                    <span class="sugestao__check-icone">✓ Selecionada</span>
                                </span>
                                <span class="sugestao__descricao"><?php echo e($sugestao['descricao']); ?></span>
                            </span>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="revisao-ia__acoes">
                <button
                    class="btn btn--primario"
                    type="submit"
                    id="adicionar-selecionadas"
                    disabled
                    aria-disabled="true"
                >Adicionar selecionadas</button>

                <a class="btn btn--secundario" href="<?php echo e($url('ia/solicitar.php?trilha=' . (int) $trilha_id)); ?>">Gerar novamente</a>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">Descartar sugestões</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
