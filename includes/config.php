<?php
declare(strict_types=1);

/*
 * Configurações da aplicação TechPath.
 *
 * Lê o arquivo .env da raiz do projeto (formato CHAVE=valor), ignora
 * linhas vazias e comentários iniciados por # e define cada par como
 * uma constante. O .env contém segredos e nunca é versionado.
 */

$caminho_env = dirname(__DIR__) . '/.env';

if (!is_file($caminho_env)) {
    throw new RuntimeException(
        'Arquivo .env não encontrado na raiz do projeto. ' .
        'Copie .env.example para .env e preencha as configurações.'
    );
}

$linhas_env = file($caminho_env, FILE_IGNORE_NEW_LINES);

if ($linhas_env === false) {
    throw new RuntimeException(
        'Não foi possível ler o arquivo .env na raiz do projeto.'
    );
}

foreach ($linhas_env as $linha) {
    $linha = trim($linha);

    if ($linha === '' || strpos($linha, '#') === 0) {
        continue;
    }

    $partes = explode('=', $linha, 2);

    if (count($partes) !== 2) {
        continue;
    }

    $chave = trim($partes[0]);
    $valor = trim($partes[1]);

    if ($chave === '') {
        continue;
    }

    if (!defined($chave)) {
        define($chave, $valor);
    }
}

$obrigatorias = ['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS'];

foreach ($obrigatorias as $chave) {
    if (!defined($chave)) {
        throw new RuntimeException(
            'Variável obrigatória ausente no .env: ' . $chave . '.'
        );
    }
}

unset(
    $caminho_env,
    $linhas_env,
    $linha,
    $partes,
    $chave,
    $valor,
    $obrigatorias
);
