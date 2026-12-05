<?php
declare(strict_types=1);

$titulo_pagina = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<section class="login-container" aria-labelledby="titulo-login">
    <div class="login-logo">
        <img
            class="login-logo__trofeu"
            src="<?php echo $escapar($url('assets/img/favicon-180.png')); ?>"
            alt=""
            width="160"
            height="160"
        >
        <span class="logo-texto">TechPath</span>
    </div>

    <div class="login-card">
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
