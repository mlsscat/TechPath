<?php
declare(strict_types=1);

$titulo_pagina = 'Criar conta';
require __DIR__ . '/includes/header.php';
?>
<section class="auth" aria-labelledby="titulo-cadastro">
    <div class="auth__cartao">
        <h1 id="titulo-cadastro">Criar conta</h1>
        <p class="auth__obrigatorio">* obrigatório</p>

        <form class="auth__form needs-validation" action="cadastro.php" method="post" novalidate>
            <div class="campo">
                <label class="campo__rotulo" for="nome">Nome *</label>
                <input
                    class="campo__controle"
                    id="nome"
                    name="nome"
                    type="text"
                    autocomplete="name"
                    aria-describedby="nome-erro nome-ok"
                    required
                >
                <span class="error-message" id="nome-erro">Informe seu nome.</span>
                <span class="success-message" id="nome-ok">Ok.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="email">E-mail *</label>
                <input
                    class="campo__controle"
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    aria-describedby="email-erro email-ok"
                    required
                >
                <span class="error-message" id="email-erro">Informe um e-mail válido.</span>
                <span class="success-message" id="email-ok">Ok.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="senha">Senha *</label>
                <input
                    class="campo__controle"
                    id="senha"
                    name="senha"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    aria-describedby="senha-apoio senha-erro senha-ok"
                    required
                >
                <p class="campo__apoio" id="senha-apoio">Mínimo de 8 caracteres.</p>
                <span class="error-message" id="senha-erro">A senha precisa ter pelo menos 8 caracteres.</span>
                <span class="success-message" id="senha-ok">Ok.</span>
            </div>

            <div class="campo">
                <label class="campo__rotulo" for="confirmar-senha">Confirmar senha *</label>
                <input
                    class="campo__controle"
                    id="confirmar-senha"
                    name="confirmar_senha"
                    type="password"
                    autocomplete="new-password"
                    aria-describedby="confirmar-senha-erro confirmar-senha-ok"
                    required
                >
                <span class="error-message" id="confirmar-senha-erro">As senhas não coincidem.</span>
                <span class="success-message" id="confirmar-senha-ok">Ok.</span>
            </div>

            <label class="campo-check" for="mostrar-senhas">
                <input
                    class="campo-check__caixa"
                    id="mostrar-senhas"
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
