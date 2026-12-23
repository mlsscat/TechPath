<?php
declare(strict_types=1);

/*
 * Atividades das trilhas do TechPath: consultas e CRUD.
 */

require_once __DIR__ . '/Database.php';

class Atividade
{
    /**
     * Lista as atividades de uma trilha na ordem definida.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar_da_trilha(int $trail_id): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, titulo, link, status, ordem, origem_ia ' .
            'FROM activities ' .
            'WHERE trail_id = :id ' .
            'ORDER BY ordem ASC, id ASC'
        );
        $consulta->execute(['id' => $trail_id]);

        return $consulta->fetchAll();
    }

    /**
     * Cria uma atividade pendente no fim da ordem da trilha.
     *
     * A origem é manual por padrão; o fluxo de IA simulado marca a atividade
     * como sugerida para exibir o badge de transparência na trilha.
     */
    public static function criar(
        int $trail_id,
        string $titulo,
        string $link,
        bool $origem_ia = false
    ): void {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT COALESCE(MAX(ordem), 0) + 1 FROM activities ' .
            'WHERE trail_id = :trail_id'
        );
        $consulta->execute(['trail_id' => $trail_id]);
        $ordem = (int) $consulta->fetchColumn();

        $inserir = $pdo->prepare(
            'INSERT INTO activities (trail_id, titulo, link, status, ' .
            'ordem, origem_ia) VALUES (:trail_id, :titulo, :link, ' .
            "'pendente', :ordem, :origem_ia)"
        );
        $inserir->execute([
            'trail_id' => $trail_id,
            'titulo' => $titulo,
            'link' => $link === '' ? null : $link,
            'ordem' => $ordem,
            'origem_ia' => $origem_ia ? 1 : 0,
        ]);
    }

    /**
     * Busca uma atividade da usuária para edição.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_para_edicao(int $id, int $user_id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT a.id, a.trail_id, a.titulo, a.link, a.status, a.ordem, ' .
            't.titulo AS trail_titulo ' .
            'FROM activities a ' .
            'INNER JOIN trails t ON t.id = a.trail_id ' .
            'WHERE a.id = :id AND t.user_id = :user_id AND t.is_template = 0 ' .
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
     * Busca uma atividade da usuária para exclusão ou troca de status.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_da_usuaria(int $id, int $user_id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT a.id, a.trail_id, a.status ' .
            'FROM activities a ' .
            'INNER JOIN trails t ON t.id = a.trail_id ' .
            'WHERE a.id = :id AND t.user_id = :user_id AND t.is_template = 0 ' .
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
     * Atualiza título e link de uma atividade.
     */
    public static function atualizar(
        int $id,
        int $trail_id,
        string $titulo,
        string $link
    ): void {
        $pdo = Database::conexao();

        $atualizar = $pdo->prepare(
            'UPDATE activities SET titulo = :titulo, link = :link ' .
            'WHERE id = :id AND trail_id = :trail_id'
        );
        $atualizar->execute([
            'titulo' => $titulo,
            'link' => $link === '' ? null : $link,
            'id' => $id,
            'trail_id' => $trail_id,
        ]);
    }

    /**
     * Exclui uma atividade da trilha.
     */
    public static function excluir(int $id, int $trail_id): void
    {
        $pdo = Database::conexao();

        $excluir = $pdo->prepare(
            'DELETE FROM activities WHERE id = :id AND trail_id = :trail_id'
        );
        $excluir->execute([
            'id' => $id,
            'trail_id' => $trail_id,
        ]);
    }

    /**
     * Define o novo status (pendente ou concluida) da atividade.
     */
    public static function atualizar_status(
        int $id,
        int $trail_id,
        string $status
    ): void {
        $pdo = Database::conexao();

        $atualizar = $pdo->prepare(
            'UPDATE activities SET status = :novo ' .
            'WHERE id = :id AND trail_id = :trail_id'
        );
        $atualizar->execute([
            'novo' => $status,
            'id' => $id,
            'trail_id' => $trail_id,
        ]);
    }
}
