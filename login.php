<?php
declare(strict_types=1);

$titulo_pagina = 'Entrar';
require __DIR__ . '/includes/header.php';

$flash = isset($_SESSION['flash']) && is_string($_SESSION['flash'])
    ? trim((string) $_SESSION['flash'])
    : '';
unset($_SESSION['flash']);
?>
<section class="auth" aria-labelledby="titulo-login">
    <div class="auth__conteudo">
        <div class="auth__faixa" aria-hidden="true">
            <img src="<?php echo $escapar($url('assets/img/techpath-faixa-trilha.svg')); ?>"
                 alt="" width="600" height="80">
        </div>
        <div class="auth__cartao">
            <h1 id="titulo-login">Entrar</h1>
            <p class="auth__subtitulo">Entre para continuar</p>

            <?php if ($flash !== ''): ?>
                <div class="alerta alerta--sucesso auth__alerta" role="status">
                    <?php echo $escapar($flash); ?>
                </div>
            <?php endif; ?>

            <form class="auth__form needs-validation" action="login.php" method="post" data-sem-post="true" novalidate>
                <div class="campo">
                    <label class="campo__rotulo" for="email">E-mail</label>
                    <input
                        class="campo__controle"
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="username"
                        aria-describedby="email-erro email-ok"
                        required
                    >
                    <span class="error-message" id="email-erro">Informe um e-mail válido.</span>
                    <span class="success-message" id="email-ok">Ok.</span>
                </div>

                <div class="campo">
                    <label class="campo__rotulo" for="senha">Senha</label>
                    <input
                        class="campo__controle"
                        id="senha"
                        name="senha"
                        type="password"
                        autocomplete="current-password"
                        aria-describedby="senha-erro senha-ok"
                        required
                    >
                    <span class="error-message" id="senha-erro">Informe sua senha.</span>
                    <span class="success-message" id="senha-ok">Ok.</span>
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
