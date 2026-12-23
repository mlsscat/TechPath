<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/classes/RecuperacaoSenha.php';

/*
 * T1.2 — Redefinir senha (ambiente acadêmico, sem envio de e-mail).
 *
 * Lê o token do link, valida (hash existente, não usado e não expirado),
 * confirma a nova senha via POST com CSRF, atualiza o hash no banco e
 * invalida o token. Tokens expirados ou já usados são recusados.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$erros = [];
$token = '';
$erro_token = '';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_post = filter_input(INPUT_POST, 'token');
    $token = is_string($token_post) ? trim($token_post) : '';
} else {
    $token_get = filter_input(INPUT_GET, 'token');
    $token = is_string($token_get) ? trim($token_get) : '';
}

$registro_token = null;

if ($token !== '') {
    try {
        $registro_token = RecuperacaoSenha::buscar_valido($token);
    } catch (PDOException $erro) {
        error_log('Falha ao validar token de redefinição de senha: ' . $erro->getMessage());
        $erro_token = 'Não foi possível validar o link agora. Tente novamente.';
    }
}

if ($registro_token === null && $erro_token === '') {
    $erro_token = 'Link inválido ou expirado. Solicite um novo link de redefinição.';
}

if (
    isset($_SERVER['REQUEST_METHOD'])
    && $_SERVER['REQUEST_METHOD'] === 'POST'
    && $registro_token !== null
) {
    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        $senha = isset($_POST['senha']) ? trim((string) $_POST['senha']) : '';
        $confirmar_senha = isset($_POST['confirmar_senha'])
            ? trim((string) $_POST['confirmar_senha'])
            : '';

        if (mb_strlen($senha, 'UTF-8') < 8) {
            $erros['senha'] = 'A senha precisa ter pelo menos 8 caracteres.';
        }

        if ($confirmar_senha !== $senha) {
            $erros['confirmar_senha'] = 'As senhas não coincidem.';
        }

        if (count($erros) === 0) {
            try {
                if (!RecuperacaoSenha::redefinir($token, $senha)) {
                    $erro_token = 'Link inválido ou expirado. Solicite um novo link de redefinição.';
                } else {
                    $_SESSION['flash'] = 'Senha redefinida! Entre com a nova senha.';

                    header('Location: login.php');
                    exit;
                }
            } catch (PDOException $erro) {
                error_log('Falha ao redefinir senha: ' . $erro->getMessage());
                $erro_token = 'Não foi possível redefinir a senha agora. Tente novamente.';
            }
        }
    }
}

$titulo_pagina = 'Redefinir senha';
require __DIR__ . '/includes/header.php';
?>
<section class="auth" aria-labelledby="titulo-redefinir">
    <div class="auth__cartao">
        <h1 id="titulo-redefinir">Redefinir senha</h1>

        <?php if ($erro_token !== ''): ?>
            <div class="alerta alerta--erro auth__alerta" role="alert">
                <?php echo e($erro_token); ?>
            </div>
            <p class="auth__alternativa">
                <a class="auth__link" href="recuperar-senha.php">Solicitar novo link</a>
            </p>
        <?php else: ?>
            <p class="auth__subtitulo">Escolha uma nova senha para sua conta.</p>

            <?php if (isset($erros['csrf'])): ?>
                <div class="alerta alerta--erro auth__alerta" role="alert">
                    <?php echo e($erros['csrf']); ?>
                </div>
            <?php endif; ?>

            <form class="auth__form needs-validation" action="redefinir-senha.php" method="post" novalidate>
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="token" value="<?php echo e($token); ?>">

                <div class="campo<?php echo isset($erros['senha']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="senha">Nova senha</label>
                    <input
                        class="campo__controle"
                        id="senha"
                        name="senha"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        aria-describedby="senha-apoio senha-erro senha-ok"
                        <?php echo isset($erros['senha']) ? 'aria-invalid="true"' : ''; ?>
                        required
                    >
                    <p class="campo__apoio" id="senha-apoio">Mínimo de 8 caracteres.</p>
                    <span class="error-message" id="senha-erro"><?php echo e(isset($erros['senha']) ? $erros['senha'] : 'A senha precisa ter pelo menos 8 caracteres.'); ?></span>
                    <span class="success-message" id="senha-ok">Ok.</span>
                </div>

                <div class="campo<?php echo isset($erros['confirmar_senha']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="confirmar-senha">Confirmar nova senha</label>
                    <input
                        class="campo__controle"
                        id="confirmar-senha"
                        name="confirmar_senha"
                        type="password"
                        autocomplete="new-password"
                        aria-describedby="confirmar-senha-erro confirmar-senha-ok"
                        <?php echo isset($erros['confirmar_senha']) ? 'aria-invalid="true"' : ''; ?>
                        required
                    >
                    <span class="error-message" id="confirmar-senha-erro"><?php echo e(isset($erros['confirmar_senha']) ? $erros['confirmar_senha'] : 'As senhas não coincidem.'); ?></span>
                    <span class="success-message" id="confirmar-senha-ok">Ok.</span>
                </div>

                <button class="btn btn--primario auth__botao" type="submit">Salvar nova senha</button>
            </form>
        <?php endif; ?>

        <p class="auth__alternativa">
            <a class="auth__link" href="login.php">Voltar para o login</a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
