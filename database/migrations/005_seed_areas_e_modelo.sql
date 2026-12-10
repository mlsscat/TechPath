-- ============================================================
-- 005_seed_areas_e_modelo.sql
-- Insere os dados iniciais fictícios do TechPath:
-- 3 áreas (Frontend, Dados e Design), 1 trilha modelo vinculada
-- à área Frontend e suas 8 atividades.
-- Deve rodar depois das migrations 001 a 004.
-- ============================================================

SET NAMES utf8mb4;

INSERT INTO areas (nome, slug, descricao, conteudo) VALUES
('Frontend', 'frontend', 'Crie as telas e interações que as pessoas veem e usam na web.', 'Comece pelo HTML, aprenda a estilizar com CSS e dê vida às páginas com JavaScript.'),
('Dados', 'dados', 'Organize, analise e transforme informações em decisões.', 'Aprenda a coletar, tratar e visualizar dados para responder perguntas reais.'),
('Design', 'design', 'Projete experiências claras, acessíveis e agradáveis.', 'Estude cores, tipografia, layout e usabilidade para criar interfaces que funcionam para todas as pessoas.');

INSERT INTO trails (user_id, area_id, titulo, descricao, is_template)
SELECT NULL, id, 'Fundamentos de Web', 'Do primeiro HTML até uma página interativa.', 1
FROM areas
WHERE slug = 'frontend';

SET @trilha_modelo_id = (
    SELECT id
    FROM trails
    WHERE is_template = 1 AND titulo = 'Fundamentos de Web'
    ORDER BY id ASC
    LIMIT 1
);

INSERT INTO activities (trail_id, titulo, link, status, ordem, origem_ia) VALUES
(@trilha_modelo_id, 'HTML básico', NULL, 'pendente', 1, FALSE),
(@trilha_modelo_id, 'CSS: layout', NULL, 'pendente', 2, FALSE),
(@trilha_modelo_id, 'JavaScript: DOM', NULL, 'pendente', 3, FALSE),
(@trilha_modelo_id, 'HTML semântico', NULL, 'pendente', 4, FALSE),
(@trilha_modelo_id, 'CSS: responsividade', NULL, 'pendente', 5, FALSE),
(@trilha_modelo_id, 'JavaScript: eventos', NULL, 'pendente', 6, FALSE),
(@trilha_modelo_id, 'Git e GitHub', NULL, 'pendente', 7, FALSE),
(@trilha_modelo_id, 'Publicação do projeto', NULL, 'pendente', 8, FALSE);
