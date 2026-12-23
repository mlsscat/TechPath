-- ============================================================
-- 006_adicionar_secoes_areas.sql
-- Adiciona as cinco seções do detalhe da área (NAVEGACAO.md T4)
-- e preenche o conteúdo fictício das áreas do seed.
-- Não altera descricao nem conteudo já existentes.
-- ============================================================

SET NAMES utf8mb4;

ALTER TABLE areas
    ADD COLUMN IF NOT EXISTS o_que_e TEXT NULL,
    ADD COLUMN IF NOT EXISTS onde_atuar TEXT NULL,
    ADD COLUMN IF NOT EXISTS conhecimentos TEXT NULL,
    ADD COLUMN IF NOT EXISTS exemplos_praticos TEXT NULL,
    ADD COLUMN IF NOT EXISTS por_onde_comecar TEXT NULL;

UPDATE areas
SET
    o_que_e = 'Frontend é a parte das aplicações que as pessoas veem e usam: páginas, botões, formulários e interações na web. Envolve transformar um desenho em uma interface funcional, acessível e responsiva.

Quem trabalha com frontend precisa equilibrar visual, comportamento e desempenho para que a experiência seja boa em qualquer tela.',
    onde_atuar = 'Você pode atuar em agências digitais, empresas de tecnologia, e-commerces, veículos de mídia e como freelancer.

Também existem oportunidades em produtos internos, estudos de design e times de marketing que precisam de interfaces próprias.',
    conhecimentos = 'HTML semântico para estruturar o conteúdo.

CSS para layout, cores, tipografia e responsividade.

JavaScript para interações, eventos e consumo de dados.

Noções de acessibilidade, Git e ferramentas de inspeção do navegador.',
    exemplos_praticos = 'Criar uma página pessoal ou portfólio responsivo.

Montar um formulário de contato com validação no navegador.

Desenvolver uma lista de tarefas que salva o progresso no navegador.

Adaptar uma página existente para celulares e telas maiores.',
    por_onde_comecar = 'Comece entendendo como uma página HTML é organizada. Depois pratique CSS construindo pequenos layouts e, em seguida, aprenda JavaScript para dar vida aos componentes.

Uma boa rotina é estudar um conceito, aplicá-lo em um projeto pequeno e publicar o resultado para acompanhar sua evolução.'
WHERE slug = 'frontend';

UPDATE areas
SET
    o_que_e = 'Dados é a área responsável por coletar, organizar e interpretar informações para apoiar decisões. Envolve cuidar da qualidade dos dados, encontrar padrões e comunicar o que os números mostram.

O trabalho vai além de planilhas: inclui preparar bases confiáveis, construir análises e contar histórias claras com os resultados.',
    onde_atuar = 'Você pode atuar em empresas de tecnologia, bancos, saúde, educação, indústria, varejo e organizações públicas.

Muitas equipes têm vagas de análise de dados, engenharia de dados e business intelligence, além de consultorias especializadas.',
    conhecimentos = 'Planilhas e SQL para consultar e organizar bases.

Lógica e estatística básica para interpretar resultados.

Python ou outra linguagem para limpar e analisar dados.

Visualização de dados e comunicação para apresentar conclusões com clareza.',
    exemplos_praticos = 'Analisar vendas de uma loja e identificar os produtos mais procurados.

Limpar uma base com cadastros duplicados antes de gerar um relatório.

Criar um painel simples com indicadores de atendimento.

Responder a uma pergunta de negócio usando dados públicos, como transporte ou educação.',
    por_onde_comecar = 'Comece praticando planilhas e aprendendo SQL, pois são ferramentas presentes em quase todo time de dados. Depois avance para lógica, estatística básica e uma linguagem de programação.

Sempre que possível, resolva perguntas reais com bases públicas e explique suas conclusões em texto curto.'
WHERE slug = 'dados';

UPDATE areas
SET
    o_que_e = 'Design de experiência e interface cuida de como as pessoas percebem e usam um produto. A área organiza informações, hierarquia visual, cores, tipografia e fluxos para que a jornada seja compreensível e acolhedora.

O foco está em resolver problemas das pessoas: entender necessidades, testar ideias e melhorar a usabilidade de forma contínua.',
    onde_atuar = 'Você pode atuar em agências, empresas de software, e-commerces, instituições de ensino e times internos de produto.

Também há espaço para trabalho autônomo em identidade visual, prototipação e consultoria de usabilidade para pequenos negócios.',
    conhecimentos = 'Princípios de hierarquia, alinhamento, contraste e espaçamento.

Pesquisa com pessoas usuárias e organização de fluxos de navegação.

Ferramentas de prototipação e testes de usabilidade.

Acessibilidade, tipografia, teoria das cores e comunicação visual.',
    exemplos_praticos = 'Redesenhar o fluxo de cadastro de um aplicativo para reduzir dúvidas.

Criar um protótipo navegável de uma loja online antes de programar.

Revisar o contraste e os rótulos de um formulário para torná-lo acessível.

Montar um guia simples de estilos com cores, fontes e componentes.',
    por_onde_comecar = 'Comece observando produtos que você usa e anotando o que facilita ou dificulta cada tarefa. Estude os fundamentos de layout e acessibilidade e pratique com exercícios de redesenho.

Depois, aprenda uma ferramenta de prototipação e peça a alguém para testar suas telas, registrando o que funcionou e o que precisa melhorar.'
WHERE slug = 'design';
