<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/classes/RecuperacaoSenha.php';

/*
 * T1.1 — Recuperar senha (ambiente acadêmico, sem envio de e-mail).
 *
 * Recebe o e-mail por POST com CSRF. Quando o e-mail existe, gera um token
 * de redefinição e exibe o link na própria tela; quando não existe, mostra
 * uma mensagem genérica. O token em texto puro nunca é gravado nem logado.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$erros = [];
$email = '';
$link_gerado = '';
$mensagem_generica = '';
$erro_geral = '';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';

        if ($email === '') {
            $erros['email'] = 'Informe um e-mail válido.';
        } elseif (mb_strlen($email, 'UTF-8') > 255) {
            $erros['email'] = 'O e-mail deve ter no máximo 255 caracteres.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        if (count($erros) === 0) {
            try {
                $token = RecuperacaoSenha::solicitar($email);

                if ($token === null) {
                    $mensagem_generica = 'Se o e-mail estiver cadastrado, geramos um link de redefinição de senha.';
                } else {
                    $link_gerado = Usuario::url_base_projeto()
                        . '/redefinir-senha.php?token=' . rawurlencode($token);
                }
            } catch (PDOException $erro) {
                error_log('Falha ao gerar link de recuperação de senha: ' . $erro->getMessage());
                $erro_geral = 'Não foi possível gerar o link agora. Tente novamente.';
            }
        }
    }
}

$titulo_pagina = 'Recuperar senha';
require __DIR__ . '/includes/header.php';
?>
<style>
    /* Estilo local: evita que a URL longa com token vaze do cartão. */
    .auth__cartao {
        min-width: 0;
    }

    .auth__url-redefinicao {
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: break-all;
    }
</style>

<section class="auth" aria-labelledby="titulo-recuperar">
    <div class="auth__cartao">
        <h1 id="titulo-recuperar">Recuperar senha</h1>
        <p class="auth__subtitulo">Informe o e-mail da sua conta para gerar um link de redefinição.</p>

        <?php if ($link_gerado !== ''): ?>
            <div class="alerta alerta--info auth__alerta" role="note">
                <div>
                    <p><strong>Ambiente acadêmico:</strong> o TechPath não envia e-mails.</p>
                    <p>Este link é exibido apenas nesta tela, vale por 1 hora e só pode ser usado uma vez.</p>
                </div>
            </div>

            <p class="campo__apoio">Link de redefinição:</p>
            <p><a class="auth__link" href="<?php echo e($link_gerado); ?>">Redefinir minha senha</a></p>
            <p class="campo__apoio auth__url-redefinicao"><?php echo e($link_gerado); ?></p>
        <?php elseif ($mensagem_generica !== ''): ?>
            <div class="alerta alerta--sucesso auth__alerta" role="status">
                <?php echo e($mensagem_generica); ?>
            </div>
        <?php elseif ($erro_geral !== ''): ?>
            <div class="alerta alerta--erro auth__alerta" role="alert">
                <?php echo e($erro_geral); ?>
            </div>
        <?php endif; ?>

        <?php if ($link_gerado === '' && $mensagem_generica === ''): ?>
            <?php if (isset($erros['csrf'])): ?>
                <div class="alerta alerta--erro auth__alerta" role="alert">
                    <?php echo e($erros['csrf']); ?>
                </div>
            <?php endif; ?>

            <form class="auth__form needs-validation" action="recuperar-senha.php" method="post" novalidate>
                <?php echo csrf_campo(); ?>

                <div class="campo<?php echo isset($erros['email']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="email">E-mail</label>
                    <input
                        class="campo__controle"
                        id="email"
                        name="email"
                        type="email"
                        maxlength="255"
                        value="<?php echo e($email); ?>"
                        autocomplete="email"
                        aria-describedby="email-erro email-ok"
                        <?php echo isset($erros['email']) ? 'aria-invalid="true"' : ''; ?>
                        required
                    >
                    <span class="error-message" id="email-erro"><?php echo e(isset($erros['email']) ? $erros['email'] : 'Informe um e-mail válido.'); ?></span>
                    <span class="success-message" id="email-ok">Ok.</span>
                </div>

                <button class="btn btn--primario auth__botao" type="submit">Gerar link de redefinição</button>
            </form>
        <?php else: ?>
            <p class="auth__alternativa">
                <a class="auth__link" href="recuperar-senha.php">Pedir outro link</a>
            </p>
        <?php endif; ?>

        <p class="auth__alternativa">
            <a class="auth__link" href="login.php">Voltar para o login</a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
