-- ============================================================
-- 001_criar_users.sql
-- Cria a tabela users: contas de acesso das usuárias do TechPath.
-- Guarda nome, e-mail único e apenas o hash da senha.
-- Engine InnoDB, charset utf8mb4, collation utf8mb4_unicode_ci.
-- ============================================================

CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
