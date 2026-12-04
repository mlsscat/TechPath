<?php
declare(strict_types=1);

/*
 * T15 — Página de erro (DESIGN.md §7.7, NAVEGACAO.md §4).
 *
 * Página amigável para 404, usada também pelo ErrorDocument do .htaccess.
 * O código HTTP é sempre 404 nesta versão; os demais códigos (403/500)
 * entram junto com o tratamento de erro das próximas fases.
 */

http_response_code(404);

$titulo_pagina = 'Página não encontrada';
$pagina_ativa = '';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <section class="erro-pagina" aria-labelledby="titulo-erro">
        <p class="erro-pagina__codigo">404</p>
        <h1 id="titulo-erro">Página não encontrada</h1>
        <p class="erro-pagina__texto">O endereço não existe ou o conteúdo foi removido.</p>

        <div class="erro-pagina__acoes">
            <a class="btn btn--primario" href="<?php echo htmlspecialchars($url('painel.php'), ENT_QUOTES, 'UTF-8'); ?>">Voltar ao painel</a>
            <a class="btn btn--secundario" href="<?php echo htmlspecialchars($url('areas/index.php'), ENT_QUOTES, 'UTF-8'); ?>">Ver áreas</a>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
