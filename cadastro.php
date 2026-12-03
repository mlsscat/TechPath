<?php
declare(strict_types=1);

$titulo_pagina = 'Criar conta';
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

    .auth__obrigatorio {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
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

    .campo__apoio {
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .campo-check {
        display: flex;
        align-items: center;
        gap: var(--esp-2);
        min-height: 44px;
        cursor: pointer;
        font-size: 1rem;
    }

    .campo-check__caixa {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--cor-primaria);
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

<section class="auth" aria-labelledby="titulo-cadastro">
    <div class="auth__cartao">
        <h1 id="titulo-cadastro">Criar conta</h1>
        <p class="auth__obrigatorio">* obrigatório</p>

        <form class="auth__form" action="cadastro.php" method="post">
            <div class="campo">
                <label class="campo__rotulo" for="nome">Nome *</label>
                <input
                    class="campo__controle"
                    id="nome"
                    name="nome"
                    type="text"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="email">E-mail *</label>
                <input
                    class="campo__controle"
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="senha">Senha *</label>
                <input
                    class="campo__controle"
                    id="senha"
                    name="senha"
                    type="password"
                    autocomplete="new-password"
                    aria-describedby="senha-apoio"
                    required
                >
                <p class="campo__apoio" id="senha-apoio">Mínimo de 8 caracteres.</p>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="confirmar_senha">Confirmar senha *</label>
                <input
                    class="campo__controle"
                    id="confirmar_senha"
                    name="confirmar_senha"
                    type="password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <label class="campo-check" for="mostrar_senhas">
                <input
                    class="campo-check__caixa"
                    id="mostrar_senhas"
                    name="mostrar_senhas"
                    type="checkbox"
                >
                Mostrar senhas
            </label>

            <button class="btn btn--primario auth__botao" type="submit">Criar conta</button>
        </form>

        <p class="auth__alternativa">
            <a class="auth__link" href="login.php">Já tenho conta</a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
