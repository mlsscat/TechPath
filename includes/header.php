<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
iniciar_sessao();

$usuaria = usuaria_atual();
$logada = $usuaria !== null;
$nome_menu = $logada ? trim((string) $usuaria['nome']) : '';
if ($nome_menu === '') {
    $nome_menu = 'Minha conta';
}

/*
 * Cabeçalho compartilhado do TechPath.
 *
 * Variáveis opcionais antes do include:
 *   $titulo_pagina  — título exibido na aba do navegador.
 *   $pagina_ativa   — painel | areas | trilhas.
 *
 * O menu móvel usa a estrutura de dropdown do FlyonUI (.dropdown,
 * .dropdown-menu, .dropdown-item) com <details> nativo, para abrir e
 * fechar sem JavaScript, conforme NAVEGACAO.md §6.4.
 *
 * Este arquivo abre o <main id="conteudo"> e o footer.php o fecha.
 * O "Sair" é enviado por POST para logout.php.
 */

$titulo = isset($titulo_pagina) ? trim((string) $titulo_pagina) : '';
if ($titulo === '') {
    $titulo = 'TechPath';
}
$titulo_completo = $titulo === 'TechPath' ? 'TechPath' : $titulo . ' · TechPath';

$pagina_ativa = isset($pagina_ativa) ? (string) $pagina_ativa : '';
if ($pagina_ativa === '') {
    $caminho_atual = isset($_SERVER['SCRIPT_NAME'])
        ? str_replace('\\', '/', (string) $_SERVER['SCRIPT_NAME'])
        : '';

    if (strpos($caminho_atual, '/areas/') !== false) {
        $pagina_ativa = 'areas';
    } elseif (strpos($caminho_atual, '/trilhas/') !== false) {
        $pagina_ativa = 'trilhas';
    } elseif (basename($caminho_atual) === 'painel.php') {
        $pagina_ativa = 'painel';
    }
}

/*
 * Descobre a URL base do projeto para funcionar tanto na raiz do
 * servidor quanto em uma subpasta (ex.: /meu_projeto_LabD/).
 */
$raiz_projeto = realpath(dirname(__DIR__));
if ($raiz_projeto === false) {
    $raiz_projeto = dirname(__DIR__);
}
$raiz_projeto = str_replace('\\', '/', $raiz_projeto);
$raiz_documento = isset($_SERVER['DOCUMENT_ROOT'])
    ? realpath((string) $_SERVER['DOCUMENT_ROOT'])
    : false;
$raiz_url = '';

if ($raiz_documento !== false) {
    $raiz_documento = str_replace('\\', '/', $raiz_documento);
    if ($raiz_documento !== '/' && strpos($raiz_projeto, $raiz_documento) === 0) {
        $raiz_url = substr($raiz_projeto, strlen($raiz_documento));
    } elseif ($raiz_documento === '/' && strpos($raiz_projeto, '/') === 0) {
        $raiz_url = $raiz_projeto;
    }
}
$raiz_url = rtrim($raiz_url, '/');

$url = function (string $caminho) use ($raiz_url): string {
    return $raiz_url . '/' . ltrim($caminho, '/');
};

$escapar = function (string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
};

$links_navegacao = [
    'painel' => ['rotulo' => 'Painel', 'caminho' => 'painel.php'],
    'areas' => ['rotulo' => 'Áreas', 'caminho' => 'areas/index.php'],
    'trilhas' => ['rotulo' => 'Trilhas', 'caminho' => 'trilhas/index.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#9d174d">
    <link rel="icon" type="image/svg+xml" href="<?php echo $escapar($url('assets/img/favicon.svg')); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo $escapar($url('assets/img/icon-192.png')); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo $escapar($url('assets/img/icon-512.png')); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $escapar($url('assets/img/apple-touch-icon.png')); ?>">
    <title><?php echo $escapar($titulo_completo); ?></title>
    <link rel="stylesheet" href="<?php echo $escapar($url('assets/css/style.css')); ?>">
</head>
<body>
    <a class="pular-link" href="#conteudo">Pular para o conteúdo</a>

    <header class="cabecalho">
        <div class="container cabecalho__interno">
            <a class="cabecalho__logo" href="<?php echo $escapar($url('painel.php')); ?>">
                <img
                    src="<?php echo $escapar($url('assets/img/favicon.svg')); ?>"
                    alt=""
                    aria-hidden="true"
                    width="32"
                    height="32"
                >
                <span class="logo-nome">TechPath</span>
            </a>

            <nav class="cabecalho__nav" aria-label="Navegação principal">
                <ul class="menu">
                    <?php if ($logada): ?>
                        <?php foreach ($links_navegacao as $chave => $link): ?>
                            <?php $ativo = $pagina_ativa === $chave; ?>
                            <li>
                                <a
                                    class="menu__link<?php echo $ativo ? ' menu__link--ativo' : ''; ?>"
                                    href="<?php echo $escapar($url($link['caminho'])); ?>"
                                    <?php echo $ativo ? 'aria-current="page"' : ''; ?>
                                ><?php echo $escapar($link['rotulo']); ?></a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <a class="menu__link" href="<?php echo $escapar($url('painel.php')); ?>"><?php echo $escapar($nome_menu); ?></a>
                        </li>
                        <li>
                            <form class="menu__form" action="<?php echo $escapar($url('logout.php')); ?>" method="post">
                                <?php echo csrf_campo(); ?>
                                <button class="menu__link menu__link--sair" type="submit">Sair</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li>
                            <a class="menu__link" href="<?php echo $escapar($url('login.php')); ?>">Entrar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <details class="menu-mobile dropdown">
                <summary class="menu-mobile__botao dropdown-toggle">
                    Menu <span class="menu-mobile__seta" aria-hidden="true">▾</span>
                </summary>

                <nav class="menu-mobile__painel dropdown-menu" aria-label="Navegação principal">
                    <ul class="menu-mobile__lista">
                        <?php if ($logada): ?>
                            <?php foreach ($links_navegacao as $chave => $link): ?>
                                <?php $ativo = $pagina_ativa === $chave; ?>
                                <li>
                                    <a
                                        class="menu-mobile__link dropdown-item<?php echo $ativo ? ' menu-mobile__link--ativo' : ''; ?>"
                                        href="<?php echo $escapar($url($link['caminho'])); ?>"
                                        <?php echo $ativo ? 'aria-current="page"' : ''; ?>
                                    ><?php echo $escapar($link['rotulo']); ?></a>
                                </li>
                            <?php endforeach; ?>
                            <li>
                                <a class="menu-mobile__link dropdown-item" href="<?php echo $escapar($url('painel.php')); ?>"><?php echo $escapar($nome_menu); ?></a>
                            </li>
                            <li>
                                <form class="menu__form" action="<?php echo $escapar($url('logout.php')); ?>" method="post">
                                    <?php echo csrf_campo(); ?>
                                    <button class="menu-mobile__link menu-mobile__link--sair dropdown-item" type="submit">Sair</button>
                                </form>
                            </li>
                        <?php else: ?>
                            <li>
                                <a class="menu-mobile__link dropdown-item" href="<?php echo $escapar($url('login.php')); ?>">Entrar</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </details>
        </div>
    </header>

    <main id="conteudo" class="conteudo" tabindex="-1">
