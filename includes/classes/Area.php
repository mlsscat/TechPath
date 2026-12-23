<?php
declare(strict_types=1);

/*
 * Catálogo de áreas de tecnologia do TechPath.
 */

require_once __DIR__ . '/Database.php';

class Area
{
    /**
     * Lista as áreas em ordem alfabética para o catálogo.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar(): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, nome, slug, descricao FROM areas ORDER BY nome'
        );
        $consulta->execute();

        return $consulta->fetchAll();
    }

    /**
     * Lista apenas id e nome das áreas para os formulários de trilha.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listar_resumidas(): array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare('SELECT id, nome FROM areas ORDER BY nome');
        $consulta->execute();

        return $consulta->fetchAll();
    }

    /**
     * Busca uma área pelo id, com todo o conteúdo para a tela de detalhe.
     *
     * @return array<string, mixed>|null
     */
    public static function buscar_por_id(int $id): ?array
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare(
            'SELECT id, nome, slug, descricao, conteudo,
                    o_que_e, onde_atuar, conhecimentos,
                    exemplos_praticos, por_onde_comecar
             FROM areas WHERE id = :id'
        );
        $consulta->execute(['id' => $id]);
        $registro = $consulta->fetch();

        return $registro === false ? null : $registro;
    }

    /**
     * Confere se a área existe antes de vincular uma trilha.
     */
    public static function existe(int $id): bool
    {
        $pdo = Database::conexao();

        $consulta = $pdo->prepare('SELECT 1 FROM areas WHERE id = :id LIMIT 1');
        $consulta->execute(['id' => $id]);

        return $consulta->fetchColumn() !== false;
    }
}
