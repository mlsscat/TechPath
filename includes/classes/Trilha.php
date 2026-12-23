<?php
declare(strict_types=1);

/*
 * Trilhas de estudo do TechPath: consultas, CRUD e cálculo de progresso.
 */

require_once __DIR__ . '/Database.php';

class Trilha
{
    /**
     * Lista as trilhas da usuária com a contagem de atividades.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar_da_usuaria(int $user_id): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT t.id, t.titulo, t.descricao, t.area_id, t.is_template, ' .
            't.criado_em, t.atualizado_em, a.nome AS area_nome, ' .
            '(SELECT COUNT(*) FROM activities at WHERE at.trail_id = t.id) ' .
            'AS total_atividades, ' .
            '(SELECT COUNT(*) FROM activities at WHERE at.trail_id = t.id ' .
            "AND at.status = 'concluida') AS concluidas_atividades " .
            'FROM trails t ' .
            'LEFT JOIN areas a ON a.id = t.area_id ' .
            'WHERE t.user_id = :user_id ' .
            'ORDER BY t.atualizado_em DESC'
        );
        $consulta->execute(['user_id' => $user_id]);

        return $consulta->fetchAll();
    }

    /**
     * Lista as trilhas modelo disponíveis para personalização.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar_modelos(): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT t.id, t.titulo, t.descricao, t.area_id, t.is_template, ' .
            'a.nome AS area_nome ' .
            'FROM trails t ' .
            'LEFT JOIN areas a ON a.id = t.area_id ' .
            'WHERE t.is_template = 1 ' .
            'ORDER BY t.titulo'
        );
        $consulta->execute();

        return $consulta->fetchAll();
    }

    /**
     * Lista as trilhas da usuária com totais para o painel.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar_do_painel(int $user_id): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT t.id, t.titulo, t.descricao, t.area_id, t.atualizado_em, ' .
            'a.nome AS area_nome, ' .
            'COUNT(act.id) AS total, ' .
            "COALESCE(SUM(CASE WHEN act.status = 'concluida' THEN 1 ELSE 0 END), 0) AS concluidas " .
            'FROM trails t ' .
            'LEFT JOIN areas a ON a.id = t.area_id ' .
            'LEFT JOIN activities act ON act.trail_id = t.id ' .
            'WHERE t.user_id = :user_id AND t.is_template = 0 ' .
            'GROUP BY t.id ' .
            'ORDER BY t.atualizado_em DESC'
        );
        $consulta->execute(['user_id' => $user_id]);

        return $consulta->fetchAll();
    }

    /**
     * Busca uma trilha própria ou modelo visível para a usuária.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_para_usuaria(int $id, int $user_id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT t.id, t.titulo, t.descricao, t.area_id, t.is_template, ' .
            'a.nome AS area_nome ' .
            'FROM trails t ' .
            'LEFT JOIN areas a ON a.id = t.area_id ' .
            'WHERE t.id = :id ' .
            'AND (t.user_id = :user_id OR t.is_template = 1) ' .
            'LIMIT 1'
        );
        $consulta->execute([
            'id' => $id,
            'user_id' => $user_id,
        ]);
        $registro = $consulta->fetch();

        return $registro === false ? null : $registro;
    }

    /**
     * Busca uma trilha da própria usuária para edição.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_para_edicao(int $id, int $user_id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, titulo, descricao, area_id, is_template ' .
            'FROM trails ' .
            'WHERE id = :id AND user_id = :user_id AND is_template = 0 ' .
            'LIMIT 1'
        );
        $consulta->execute([
            'id' => $id,
            'user_id' => $user_id,
        ]);
        $registro = $consulta->fetch();

        return $registro === false ? null : $registro;
    }

    /**
     * Busca uma trilha própria (id e título) para adicionar atividades.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_propria(int $id, int $user_id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, titulo FROM trails ' .
            'WHERE id = :id AND user_id = :user_id AND is_template = 0 ' .
            'LIMIT 1'
        );
        $consulta->execute([
            'id' => $id,
            'user_id' => $user_id,
        ]);
        $registro = $consulta->fetch();

        return $registro === false ? null : $registro;
    }

    /**
     * Informa se a trilha existe, é da usuária e não é modelo.
     */
    public static function pertence_usuaria(int $id, int $user_id): bool
    {
        return self::buscar_para_edicao($id, $user_id) !== null;
    }

    /**
     * Cria uma trilha própria da usuária.
     */
    public static function criar(
        int $user_id,
        ?int $area_id,
        string $titulo,
        string $descricao
    ): void {
        $pdo = Database::conexao();

        $inserir = $pdo->prepare(
            'INSERT INTO trails (user_id, area_id, titulo, descricao, ' .
            'is_template) VALUES (:user_id, :area_id, :titulo, ' .
            ':descricao, 0)'
        );
        $inserir->execute([
            'user_id' => $user_id,
            'area_id' => $area_id,
            'titulo' => $titulo,
            'descricao' => $descricao,
        ]);
    }

    /**
     * Atualiza os dados de uma trilha da usuária.
     */
    public static function atualizar(
        int $id,
        int $user_id,
        string $titulo,
        string $descricao,
        ?int $area_id
    ): void {
        $pdo = Database::conexao();

        $atualizar = $pdo->prepare(
            'UPDATE trails SET titulo = :titulo, descricao = :descricao, ' .
            'area_id = :area_id, atualizado_em = CURRENT_TIMESTAMP ' .
            'WHERE id = :id AND user_id = :user_id'
        );
        $atualizar->execute([
            'titulo' => $titulo,
            'descricao' => $descricao,
            'area_id' => $area_id,
            'id' => $id,
            'user_id' => $user_id,
        ]);
    }

    /**
     * Exclui uma trilha da usuária (as atividades caem em cascata).
     */
    public static function excluir(int $id, int $user_id): void
    {
        $pdo = Database::conexao();

        $excluir = $pdo->prepare(
            'DELETE FROM trails WHERE id = :id AND user_id = :user_id'
        );
        $excluir->execute([
            'id' => $id,
            'user_id' => $user_id,
        ]);
    }

    /**
     * Calcula o progresso de uma trilha pelas atividades concluídas.
     *
     * A classe não filtra por usuária: quem chama deve verificar antes se a
     * trilha pertence à sessão (ou é um modelo). Quando nenhuma conexão é
     * informada, usa a conexão única da classe Database.
     *
     * @param int $trailId Trilha a ser consultada.
     * @param PDO|null $pdo Conexão PDO já existente (opcional).
     * @return array{total: int, concluidas: int, pct: int}
     */
    public static function calcular_progresso(int $trailId, ?PDO $pdo = null): array
    {
        if ($pdo === null) {
            $pdo = Database::conexao();
        }

        $consulta = $pdo->prepare(
            'SELECT COUNT(*) AS total, ' .
            "COALESCE(SUM(CASE WHEN status = 'concluida' THEN 1 ELSE 0 END), 0) AS concluidas " .
            'FROM activities ' .
            'WHERE trail_id = :trail_id'
        );
        $consulta->execute(['trail_id' => $trailId]);
        $registro = $consulta->fetch();

        $total = $registro !== false ? (int) $registro['total'] : 0;
        $concluidas = $registro !== false ? (int) $registro['concluidas'] : 0;
        $concluidas = max(0, min($total, $concluidas));

        $pct = $total > 0
            ? (int) round(($concluidas / $total) * 100)
            : 0;

        return [
            'total' => $total,
            'concluidas' => $concluidas,
            'pct' => max(0, min(100, $pct)),
        ];
    }
}
