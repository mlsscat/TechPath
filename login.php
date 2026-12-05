<?php
declare(strict_types=1);

$titulo_pagina = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<section class="auth" aria-labelledby="titulo-login">
    <div class="auth__conteudo">
        <div class="auth__cartao">
            <div class="auth__banner">
                <img
                    src="assets/img/techpath-login-ilustracao-mobile.png"
                    alt=""
                    aria-hidden="true"
                >
            </div>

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
        <div class="auth__ilustracao">
            <img
                src="assets/img/techpath-login-ilustracao-v2.svg"
                alt=""
                width="600"
                height="520"
                aria-hidden="true"
            >
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
