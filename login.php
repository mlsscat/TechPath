<?php
declare(strict_types=1);

$titulo_pagina = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<style>
    /*
     * Estilos locais da tela de autenticação.
     * Os componentes .campo e .btn ainda não existem no style.css base;
     * ficam aqui para não alterar arquivos fora do escopo desta tarefa.
     */
    .auth {
        padding-inline: var(--esp-4);
    }

    .auth__cartao {
        width: 100%;
        max-width: 400px;
        margin-inline: auto;
        padding: var(--esp-5);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-lg);
        background: var(--cor-superficie);
        box-shadow: var(--sombra-1);
    }

    .auth__subtitulo {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
    }

    .auth__form {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
        margin-top: var(--esp-5);
    }

    .campo {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
    }

    .campo__rotulo {
        font-size: 0.9375rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .campo__controle {
        width: 100%;
        min-height: 44px;
        padding: 0.625rem 0.75rem;
        border: 1px solid var(--cor-borda-campo);
        border-radius: var(--raio-md);
        background: var(--cor-superficie);
        color: var(--cor-texto);
        line-height: 1.4;
    }

    .campo__controle:focus {
        border-color: var(--cor-primaria);
        outline: 3px solid var(--cor-foco);
        outline-offset: 2px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding-inline: var(--esp-4);
        border: 1px solid transparent;
        border-radius: var(--raio-md);
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        transition: background-color var(--transicao), color var(--transicao);
    }

    .btn--primario {
        background: var(--cor-primaria);
        color: #ffffff;
    }

    .btn--primario:hover {
        background: var(--cor-primaria-escura);
        color: #ffffff;
    }

    .btn--primario:active {
        background: var(--cor-primaria-escura);
    }

    .auth__botao {
        width: 100%;
    }

    .auth__alternativa {
        margin-top: var(--esp-4);
        color: var(--cor-texto-suave);
        font-size: 0.9375rem;
        text-align: center;
    }

    .auth__link {
        color: var(--cor-primaria);
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .auth__link:hover {
        color: var(--cor-primaria-escura);
    }

    @media (min-width: 1024px) {
        .auth__cartao {
            padding: var(--esp-6);
        }
    }
</style>

<section class="auth" aria-labelledby="titulo-login">
    <div class="auth__cartao">
        <h1 id="titulo-login">Entrar</h1>
        <p class="auth__subtitulo">Entre para continuar</p>

        <!-- Espaço reservado para o alerta de erro (ex.: "E-mail ou senha incorretos."). -->

        <form class="auth__form" action="login.php" method="post">
            <div class="campo">
                <label class="campo__rotulo" for="email">E-mail</label>
                <input
                    class="campo__controle"
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="senha">Senha</label>
                <input
                    class="campo__controle"
                    id="senha"
                    name="senha"
                    type="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button class="btn btn--primario auth__botao" type="submit">Entrar</button>
        </form>

        <p class="auth__alternativa">
            <a class="auth__link" href="cadastro.php">Não tem conta? Criar conta</a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
