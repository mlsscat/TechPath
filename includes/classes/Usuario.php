<?php
declare(strict_types=1);

/*
 * Cadastro, autenticação, sessão e CSRF das usuárias do TechPath.
 *
 * As funções equivalentes de includes/auth.php continuam existindo como
 * wrappers finos para não quebrar as páginas que já as chamam.
 */

require_once __DIR__ . '/Database.php';

class Usuario
{
    /**
     * Inicia a sessão uma única vez, com cookie httponly e SameSite=Lax.
     */
    public static function iniciar_sessao(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }

    /**
     * Retorna o token CSRF da sessão, gerando um novo quando ainda não existir.
     */
    public static function csrf_token(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Monta o campo oculto com o token CSRF para os formulários POST.
     */
    public static function csrf_campo(): string
    {
        return '<input type="hidden" name="csrf_token" value="' .
            htmlspecialchars(self::csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Confere se o token enviado pelo formulário POST é o da sessão.
     */
    public static function csrf_validar(): bool
    {
        if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token'])) {
            return false;
        }

        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }

    /**
     * Informa se existe uma usuária autenticada na sessão.
     */
    public static function logada(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Retorna os dados básicos da usuária logada, ou null se não houver sessão.
     *
     * @return array{id: mixed, nome: string, email: string}|null
     */
    public static function atual(): ?array
    {
        if (!self::logada()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'nome' => isset($_SESSION['nome']) ? (string) $_SESSION['nome'] : '',
            'email' => isset($_SESSION['email']) ? (string) $_SESSION['email'] : '',
        ];
    }

    /**
     * Descobre o caminho URL da raiz do projeto (funciona em subpastas).
     */
    public static function url_base_projeto(): string
    {
        $raiz_projeto = str_replace('\\', '/', dirname(__DIR__, 2));
        $raiz_documento = isset($_SERVER['DOCUMENT_ROOT'])
            ? realpath((string) $_SERVER['DOCUMENT_ROOT'])
            : false;

        if ($raiz_documento === false) {
            return '';
        }

        $raiz_documento = str_replace('\\', '/', $raiz_documento);

        if ($raiz_documento === '/') {
            return rtrim($raiz_projeto, '/');
        }

        if (strpos($raiz_projeto, $raiz_documento) === 0) {
            return rtrim(substr($raiz_projeto, strlen($raiz_documento)), '/');
        }

        return '';
    }

    /**
     * Redireciona para o login quando não houver usuária autenticada.
     */
    public static function exigir_login(): void
    {
        if (self::logada()) {
            return;
        }

        header('Location: ' . self::url_base_projeto() . '/login.php');
        exit;
    }

    /**
     * Encerra a sessão e remove o cookie de sessão.
     */
    public static function sair(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametros_cookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros_cookie['path'],
                $parametros_cookie['domain'],
                $parametros_cookie['secure'],
                $parametros_cookie['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Valida os campos do formulário de cadastro e devolve os erros por campo.
     *
     * @return array<string, string>
     */
    public static function validar_cadastro(
        string $nome,
        string $email,
        string $senha,
        string $confirmar_senha
    ): array {
        $erros = [];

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

        return $erros;
    }

    /**
     * Cadastra uma nova usuária com senha em hash.
     *
     * Retorna false quando o e-mail já existe; outros erros de banco são
     * repassados como exceção, como antes.
     */
    public static function cadastrar(string $nome, string $email, string $senha): bool
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT 1 FROM users WHERE email = :email LIMIT 1'
        );
        $consulta->execute([':email' => $email]);

        if ($consulta->fetchColumn() !== false) {
            return false;
        }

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
        } catch (PDOException $erro) {
            if ((string) $erro->getCode() === '23000') {
                return false;
            }

            throw $erro;
        }

        return true;
    }

    /**
     * Autentica e-mail e senha; em sucesso, grava os dados na sessão.
     */
    public static function autenticar(string $email, string $senha): bool
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, nome, email, senha_hash FROM users ' .
            'WHERE email = :email LIMIT 1'
        );
        $consulta->execute([':email' => $email]);

        $usuario = $consulta->fetch();

        if ($usuario === false || !password_verify($senha, (string) $usuario['senha_hash'])) {
            return false;
        }

        session_regenerate_id(true);

        unset($_SESSION['csrf_token']);
        self::csrf_token();

        $_SESSION['user_id'] = (int) $usuario['id'];
        $_SESSION['nome'] = (string) $usuario['nome'];
        $_SESSION['email'] = (string) $usuario['email'];

        return true;
    }
}
