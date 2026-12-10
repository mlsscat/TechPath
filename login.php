<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$erros = [];
$email = '';
$erro_login = '';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
        $senha = isset($_POST['senha']) ? trim((string) $_POST['senha']) : '';

        if ($email === '') {
            $erros['email'] = 'Informe um e-mail válido.';
        } elseif (mb_strlen($email, 'UTF-8') > 255) {
            $erros['email'] = 'O e-mail deve ter no máximo 255 caracteres.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        if ($senha === '') {
            $erros['senha'] = 'Informe sua senha.';
        }

        if (count($erros) === 0) {
            $consulta = $pdo->prepare(
                'SELECT id, nome, email, senha_hash FROM users ' .
                'WHERE email = :email LIMIT 1'
            );
            $consulta->execute([':email' => $email]);

            $usuario = $consulta->fetch();

            if ($usuario === false || !password_verify($senha, (string) $usuario['senha_hash'])) {
                $erro_login = 'E-mail ou senha incorretos.';
            } else {
                session_regenerate_id(true);

                unset($_SESSION['csrf_token']);
                csrf_token();

                $_SESSION['user_id'] = (int) $usuario['id'];
                $_SESSION['nome'] = (string) $usuario['nome'];
                $_SESSION['email'] = (string) $usuario['email'];

                header('Location: painel.php');
                exit;
            }
        }
    }
}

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

            <?php if ($erro_login !== '' || isset($erros['csrf'])): ?>
                <div class="alerta alerta--erro auth__alerta" role="alert">
                    <?php echo $escapar($erro_login !== '' ? $erro_login : $erros['csrf']); ?>
                </div>
            <?php endif; ?>

            <form class="auth__form needs-validation" action="login.php" method="post" novalidate>
                <?php echo csrf_campo(); ?>

                <div class="campo<?php echo isset($erros['email']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="email">E-mail</label>
                    <input
                        class="campo__controle"
                        id="email"
                        name="email"
                        type="email"
                        maxlength="255"
                        value="<?php echo $escapar($email); ?>"
                        autocomplete="username"
                        aria-describedby="email-erro email-ok"
                        <?php echo isset($erros['email']) ? 'aria-invalid="true"' : ''; ?>
                        required
                    >
                    <span class="error-message" id="email-erro"><?php echo $escapar(isset($erros['email']) ? $erros['email'] : 'Informe um e-mail válido.'); ?></span>
                    <span class="success-message" id="email-ok">Ok.</span>
                </div>

                <div class="campo<?php echo isset($erros['senha']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="senha">Senha</label>
                    <input
                        class="campo__controle"
                        id="senha"
                        name="senha"
                        type="password"
                        autocomplete="current-password"
                        aria-describedby="senha-erro senha-ok"
                        <?php echo isset($erros['senha']) ? 'aria-invalid="true"' : ''; ?>
                        required
                    >
                    <span class="error-message" id="senha-erro"><?php echo $escapar(isset($erros['senha']) ? $erros['senha'] : 'Informe sua senha.'); ?></span>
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
