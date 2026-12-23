<?php
declare(strict_types=1);

/*
 * Sessão e controle de acesso do TechPath.
 *
 * Wrappers finos para a classe Usuario, mantidos para as páginas que já
 * chamam as funções antigas. A sessão é iniciada ao incluir este arquivo.
 */

require_once __DIR__ . '/classes/Usuario.php';

Usuario::iniciar_sessao();

/**
 * Inicia a sessão uma única vez, com cookie httponly e SameSite=Lax.
 */
function iniciar_sessao(): void
{
    Usuario::iniciar_sessao();
}

/**
 * Retorna o token CSRF da sessão, gerando um novo quando ainda não existir.
 */
function csrf_token(): string
{
    return Usuario::csrf_token();
}

/**
 * Monta o campo oculto com o token CSRF para os formulários POST.
 */
function csrf_campo(): string
{
    return Usuario::csrf_campo();
}

/**
 * Confere se o token enviado pelo formulário POST é o da sessão.
 */
function csrf_validar(): bool
{
    return Usuario::csrf_validar();
}

/**
 * Informa se existe uma usuária autenticada na sessão.
 */
function usuaria_logada(): bool
{
    return Usuario::logada();
}

/**
 * Retorna os dados básicos da usuária logada, ou null se não houver sessão.
 *
 * @return array{id: mixed, nome: string, email: string}|null
 */
function usuaria_atual(): ?array
{
    return Usuario::atual();
}

/**
 * Redireciona para o login quando não houver usuária autenticada.
 */
function exigir_login(): void
{
    Usuario::exigir_login();
}

/**
 * Descobre o caminho URL da raiz do projeto (funciona em subpastas).
 */
function url_base_projeto(): string
{
    return Usuario::url_base_projeto();
}
