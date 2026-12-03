<?php
declare(strict_types=1);

$titulo_pagina = 'Criar conta';
require __DIR__ . '/includes/header.php';
?>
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
