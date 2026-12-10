-- ============================================================
-- 004_criar_activities.sql
-- Cria a tabela activities: atividades de cada trilha, com status
-- pendente/concluída, link opcional, ordem e origem (IA ou não).
-- trail_id é NOT NULL e usa FK para trails(id) ON DELETE CASCADE.
-- Engine InnoDB, charset utf8mb4, collation utf8mb4_unicode_ci.
-- ============================================================

CREATE TABLE IF NOT EXISTS activities (
    id INT NOT NULL AUTO_INCREMENT,
    trail_id INT NOT NULL,
    titulo VARCHAR(120) NOT NULL,
    link VARCHAR(255) NULL,
    status ENUM('pendente', 'concluida') NOT NULL DEFAULT 'pendente',
    ordem INT NOT NULL DEFAULT 0,
    origem_ia BOOLEAN NOT NULL DEFAULT FALSE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_activities_trail_id (trail_id),
    CONSTRAINT fk_activities_trail
        FOREIGN KEY (trail_id) REFERENCES trails (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
