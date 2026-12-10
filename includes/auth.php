<?php
declare(strict_types=1);

/*
 * Sessão e controle de acesso do TechPath.
 *
 * Toda página que incluir este arquivo passa a ter uma sessão ativa.
 * As funções abaixo são declaradas antes da chamada de iniciar_sessao(),
 * mas o PHP as registra na compilação do arquivo, então a ordem não
 * impede o uso.
 */

iniciar_sessao();

/**
 * Inicia a sessão uma única vez, com cookie httponly e SameSite=Lax.
 */
function iniciar_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Retorna o token CSRF da sessão, gerando um novo quando ainda não existir.
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Monta o campo oculto com o token CSRF para os formulários POST.
 */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Confere se o token enviado pelo formulário POST é o da sessão.
 */
function csrf_validar(): bool
{
    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token'])) {
        return false;
    }

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/**
 * Informa se existe uma usuária autenticada na sessão.
 */
function usuaria_logada(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Retorna os dados básicos da usuária logada, ou null se não houver sessão.
 *
 * @return array{id: mixed, nome: string, email: string}|null
 */
function usuaria_atual(): ?array
{
    if (!usuaria_logada()) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'nome' => isset($_SESSION['nome']) ? (string) $_SESSION['nome'] : '',
        'email' => isset($_SESSION['email']) ? (string) $_SESSION['email'] : '',
    ];
}

/**
 * Redireciona para o login quando não houver usuária autenticada.
 */
function exigir_login(): void
{
    if (usuaria_logada()) {
        return;
    }

    header('Location: ' . url_base_projeto() . '/login.php');
    exit;
}

/**
 * Descobre o caminho URL da raiz do projeto (funciona em subpastas).
 */
function url_base_projeto(): string
{
    $raiz_projeto = str_replace('\\', '/', dirname(__DIR__));
    $raiz_documento = isset($_SERVER['DOCUMENT_ROOT'])
        ? realpath((string) $_SERVER['DOCUMENT_ROOT'])
        : false;

    if ($raiz_documento === false) {
        return '';
    }

    $raiz_documento = str_replace('\\', '/', $raiz_documento);

    if ($raiz_documento === '/') {
        return rtrim($raiz_projeto, '/');
    }

    if (strpos($raiz_projeto, $raiz_documento) === 0) {
        return rtrim(substr($raiz_projeto, strlen($raiz_documento)), '/');
    }

    return '';
}
