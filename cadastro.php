<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$erros = [];
$nome = '';
$email = '';

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        $nome = isset($_POST['nome']) ? trim((string) $_POST['nome']) : '';
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
        $senha = isset($_POST['senha']) ? trim((string) $_POST['senha']) : '';
        $confirmar_senha = isset($_POST['confirmar_senha'])
            ? trim((string) $_POST['confirmar_senha'])
            : '';

        if ($nome === '') {
            $erros['nome'] = 'Informe seu nome.';
        } elseif (mb_strlen($nome, 'UTF-8') > 100) {
            $erros['nome'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        if ($email === '') {
            $erros['email'] = 'Informe um e-mail válido.';
        } elseif (mb_strlen($email, 'UTF-8') > 255) {
            $erros['email'] = 'O e-mail deve ter no máximo 255 caracteres.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        if (mb_strlen($senha, 'UTF-8') < 8) {
            $erros['senha'] = 'A senha precisa ter pelo menos 8 caracteres.';
        }

        if ($confirmar_senha !== $senha) {
            $erros['confirmar_senha'] = 'As senhas não coincidem.';
        }

        if (count($erros) === 0) {
            $consulta = $pdo->prepare(
                'SELECT 1 FROM users WHERE email = :email LIMIT 1'
            );
            $consulta->execute([':email' => $email]);

            if ($consulta->fetchColumn() !== false) {
                $erros['email'] = 'Este e-mail já está cadastrado.';
            }
        }

        if (count($erros) === 0) {
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $inserir = $pdo->prepare(
                'INSERT INTO users (nome, email, senha_hash) ' .
                'VALUES (:nome, :email, :hash)'
            );

            try {
                $inserir->execute([
                    ':nome' => $nome,
                    ':email' => $email,
                    ':hash' => $hash,
                ]);

                $_SESSION['flash'] = 'Conta criada! Faça login para continuar.';

                header('Location: login.php');
                exit;
            } catch (PDOException $erro) {
                if ((string) $erro->getCode() === '23000') {
                    $erros['email'] = 'Este e-mail já está cadastrado.';
                } else {
                    throw $erro;
                }
            }
        }
    }
}

$titulo_pagina = 'Criar conta';
require __DIR__ . '/includes/header.php';
?>
<section class="auth" aria-labelledby="titulo-cadastro">
    <div class="auth__cartao">
        <h1 id="titulo-cadastro">Criar conta</h1>
        <p class="auth__obrigatorio">* obrigatório</p>

        <form class="auth__form needs-validation" action="cadastro.php" method="post" novalidate>
            <?php echo csrf_campo(); ?>

            <?php if (count($erros) > 0): ?>
                <div class="alerta alerta--erro" role="alert">
                    <div>
                        <p><strong>Não foi possível criar sua conta:</strong></p>
                        <ul>
                            <?php foreach ($erros as $erro): ?>
                                <li><?php echo $escapar($erro); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <div class="campo<?php echo isset($erros['nome']) ? ' campo--erro' : ''; ?>">
                <label class="campo__rotulo" for="nome">Nome *</label>
                <input
                    class="campo__controle"
                    id="nome"
                    name="nome"
                    type="text"
                    maxlength="100"
                    value="<?php echo $escapar($nome); ?>"
                    autocomplete="name"
                    aria-describedby="nome-erro nome-ok"
                    <?php echo isset($erros['nome']) ? 'aria-invalid="true"' : ''; ?>
                    required
                >
                <span class="error-message" id="nome-erro"><?php echo $escapar(isset($erros['nome']) ? $erros['nome'] : 'Informe seu nome.'); ?></span>
                <span class="success-message" id="nome-ok">Ok.</span>
            </div>

            <div class="campo<?php echo isset($erros['email']) ? ' campo--erro' : ''; ?>">
                <label class="campo__rotulo" for="email">E-mail *</label>
                <input
                    class="campo__controle"
                    id="email"
                    name="email"
                    type="email"
                    maxlength="255"
                    value="<?php echo $escapar($email); ?>"
                    autocomplete="email"
                    aria-describedby="email-erro email-ok"
                    <?php echo isset($erros['email']) ? 'aria-invalid="true"' : ''; ?>
                    required
                >
                <span class="error-message" id="email-erro"><?php echo $escapar(isset($erros['email']) ? $erros['email'] : 'Informe um e-mail válido.'); ?></span>
                <span class="success-message" id="email-ok">Ok.</span>
            </div>

            <div class="campo<?php echo isset($erros['senha']) ? ' campo--erro' : ''; ?>">
                <label class="campo__rotulo" for="senha">Senha *</label>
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
                <span class="error-message" id="senha-erro"><?php echo $escapar(isset($erros['senha']) ? $erros['senha'] : 'A senha precisa ter pelo menos 8 caracteres.'); ?></span>
                <span class="success-message" id="senha-ok">Ok.</span>
            </div>

            <div class="campo<?php echo isset($erros['confirmar_senha']) ? ' campo--erro' : ''; ?>">
                <label class="campo__rotulo" for="confirmar-senha">Confirmar senha *</label>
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
                <span class="error-message" id="confirmar-senha-erro"><?php echo $escapar(isset($erros['confirmar_senha']) ? $erros['confirmar_senha'] : 'As senhas não coincidem.'); ?></span>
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
