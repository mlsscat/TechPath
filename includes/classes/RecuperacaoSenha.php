<?php
declare(strict_types=1);

/*
 * Recuperação de senha do TechPath (ambiente acadêmico, sem envio de e-mail).
 *
 * O token é aleatório (32 bytes), exibido uma única vez na tela e guardado
 * apenas como hash SHA-256. Vale por 1 hora e é invalidado depois do uso.
 */

require_once __DIR__ . '/Database.php';

class RecuperacaoSenha
{
    /**
     * Gera um token para o e-mail informado e devolve o token em texto puro.
     *
     * Retorna null quando o e-mail não está cadastrado, sem gravar nada.
     */
    public static function solicitar(string $email): ?string
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email LIMIT 1'
        );
        $consulta->execute([':email' => $email]);
        $user_id = $consulta->fetchColumn();

        if ($user_id === false) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);

        $inserir = $pdo->prepare(
            'INSERT INTO password_resets (user_id, token_hash, expira_em) ' .
            'VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
        );
        $inserir->execute([
            ':user_id' => (int) $user_id,
            ':token_hash' => $token_hash,
        ]);

        return $token;
    }

    /**
     * Busca um token válido: hash existente, ainda não usado e não expirado.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_valido(string $token): ?array
    {
        if (!self::token_tem_formato_valido($token)) {
            return null;
        }

        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, user_id, token_hash, expira_em, usado_em ' .
            'FROM password_resets ' .
            'WHERE token_hash = :token_hash ' .
            'AND usado_em IS NULL AND expira_em > NOW() ' .
            'ORDER BY id DESC LIMIT 1'
        );
        $consulta->execute([':token_hash' => hash('sha256', $token)]);
        $registro = $consulta->fetch();

        return $registro === false ? null : $registro;
    }

    /**
     * Troca a senha da dona do token e invalida os tokens pendentes dela.
     *
     * Retorna false quando o token é inválido, já foi usado ou expirou.
     */
    public static function redefinir(string $token, string $senha): bool
    {
        if (!self::token_tem_formato_valido($token)) {
            return false;
        }

        if (mb_strlen($senha, 'UTF-8') < 8) {
            return false;
        }

        $pdo = Database::conexao();
        $token_hash = hash('sha256', $token);
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $pdo->beginTransaction();

        try {
            $consulta = $pdo->prepare(
                'SELECT id, user_id FROM password_resets ' .
                'WHERE token_hash = :token_hash ' .
                'AND usado_em IS NULL AND expira_em > NOW() ' .
                'ORDER BY id DESC LIMIT 1 FOR UPDATE'
            );
            $consulta->execute([':token_hash' => $token_hash]);
            $registro = $consulta->fetch();

            if ($registro === false) {
                $pdo->rollBack();
                return false;
            }

            $user_id = (int) $registro['user_id'];

            $atualizar_senha = $pdo->prepare(
                'UPDATE users SET senha_hash = :senha_hash WHERE id = :id'
            );
            $atualizar_senha->execute([
                ':senha_hash' => $senha_hash,
                ':id' => $user_id,
            ]);

            $invalidar = $pdo->prepare(
                'UPDATE password_resets SET usado_em = NOW() ' .
                'WHERE user_id = :user_id AND usado_em IS NULL'
            );
            $invalidar->execute([':user_id' => $user_id]);

            $pdo->commit();

            return true;
        } catch (Throwable $erro) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $erro;
        }
    }

    /**
     * Confere o formato esperado do token: 64 caracteres hexadecimais.
     */
    private static function token_tem_formato_valido(string $token): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/', $token) === 1;
    }
}
