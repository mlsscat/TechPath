-- ============================================================
-- 003_criar_trails.sql
-- Cria a tabela trails: trilhas de estudo.
-- user_id NULL indica trilha modelo (sem dona) e area_id NULL
-- indica trilha sem área vinculada.
-- FKs: users(id) ON DELETE CASCADE e areas(id) ON DELETE SET NULL.
-- Engine InnoDB, charset utf8mb4, collation utf8mb4_unicode_ci.
-- ============================================================

CREATE TABLE IF NOT EXISTS trails (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NULL,
    area_id INT NULL,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NULL,
    is_template BOOLEAN NOT NULL DEFAULT FALSE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_trails_user_id (user_id),
    KEY idx_trails_area_id (area_id),
    CONSTRAINT fk_trails_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_trails_area
        FOREIGN KEY (area_id) REFERENCES areas (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
