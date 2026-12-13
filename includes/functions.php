<?php
declare(strict_types=1);

/*
 * Funções compartilhadas do TechPath.
 *
 * O cálculo de progresso fica aqui para que o painel e a tela da trilha
 * usem sempre a mesma fórmula: nenhuma atividade concluída = 0%.
 */

/**
 * Calcula o progresso de uma trilha pelas atividades concluídas.
 *
 * A função não filtra por usuária: quem a chama deve verificar antes se a
 * trilha pertence à sessão (ou é um modelo). Quando nenhuma conexão é
 * informada, abre uma a partir de includes/db.php.
 *
 * @param int $trailId Trilha a ser consultada.
 * @param PDO|null $pdo Conexão PDO já existente (opcional).
 * @return array{total: int, concluidas: int, pct: int}
 */
function calcular_progresso(int $trailId, ?PDO $pdo = null): array
{
    if ($pdo === null) {
        require __DIR__ . '/db.php';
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
