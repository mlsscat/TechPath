-- ============================================================
-- 002_criar_areas.sql
-- Cria a tabela areas: catálogo de áreas de tecnologia com
-- descrição curta e conteúdo introdutório.
-- Engine InnoDB, charset utf8mb4, collation utf8mb4_unicode_ci.
-- ============================================================

CREATE TABLE IF NOT EXISTS areas (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_areas_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
