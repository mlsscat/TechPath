<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

/*
 * T4 — Detalhe da área (DESIGN.md §4/§7.5, NAVEGACAO.md §4).
 *
 * Conteúdo de exemplo fixo para validar a leitura, as seções e o CTA.
 * A consulta ao banco entra na Fase 2 do PLANO.md. Por enquanto, um id
 * ausente ou desconhecido exibe o estado "Área não encontrada".
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$areas = [
    'frontend' => [
        'nome' => 'Frontend',
        'pastel' => 'rosa',
        'resumo' => 'A área que transforma ideias em telas claras, acessíveis e agradáveis de usar no navegador.',
        'o_que_e' => [
            'Frontend é a parte do produto que a pessoa vê e usa. Envolve estruturar o conteúdo com HTML, aplicar o visual com CSS e dar comportamento às interações com JavaScript.',
            'O trabalho vai além de deixar a tela bonita: é garantir que tudo funcione em celular e computador, carregue rápido e possa ser usado por qualquer pessoa. A colaboração com design e backend faz parte do dia a dia.',
        ],
        'onde_atuar' => [
            'Empresas de tecnologia e produtos digitais.',
            'Agências e estúdios de desenvolvimento.',
            'Times internos de marketing, e-commerce e educação.',
            'Projetos como freelancer, após ganhar experiência.',
        ],
        'conhecimentos' => [
            'HTML semântico e acessibilidade.',
            'CSS: layout, responsividade e variáveis.',
            'JavaScript e manipulação do DOM.',
            'Consumo de APIs e estados de carregamento.',
            'Git, testes no navegador e noções de desempenho.',
        ],
        'por_onde_comecar' => [
            'Monte uma página simples com título, textos, imagens e links em HTML.',
            'Pratique CSS criando um layout que funcione bem em 360px e em 1280px.',
            'Adicione interações pequenas com JavaScript, como abrir um menu ou validar um campo.',
            'Publique um projeto e peça para alguém testar no celular e no computador.',
        ],
    ],
    'backend' => [
        'nome' => 'Backend',
        'pastel' => 'ceu',
        'resumo' => 'A área que cuida da lógica, dos dados e da comunicação entre o que a pessoa vê e o que o sistema faz.',
        'o_que_e' => [
            'Backend é o conjunto de programas que roda no servidor. Ele recebe pedidos do site ou aplicativo, aplica as regras de negócio, consulta o banco de dados e devolve a resposta.',
            'Quem trabalha com backend pensa em segurança, desempenho e confiabilidade. Também documenta e mantém APIs para que outras partes do produto consigam usar o mesmo serviço.',
        ],
        'onde_atuar' => [
            'Empresas de software, bancos, saúde e varejo.',
            'Times de plataforma, integração e infraestrutura.',
            'Startups e produtos digitais em crescimento.',
            'Consultorias e projetos de modernização de sistemas.',
        ],
        'conhecimentos' => [
            'Uma linguagem de programação, como PHP, Python ou Java.',
            'Fundamentos de banco de dados e SQL.',
            'Criação e consumo de APIs HTTP.',
            'Autenticação, permissões e proteção de dados.',
            'Testes, versionamento e leitura de logs.',
        ],
        'por_onde_comecar' => [
            'Escolha uma linguagem e pratique lógica com pequenos exercícios.',
            'Aprenda a criar, ler e alterar dados em uma tabela simples.',
            'Construa uma API que receba e devolva informações em formato JSON.',
            'Adicione validação de entrada e tratamento de erros antes de publicar.',
        ],
    ],
    'dados' => [
        'nome' => 'Dados',
        'pastel' => 'manteiga',
        'resumo' => 'A área que organiza informações e ajuda a responder perguntas com evidências.',
        'o_que_e' => [
            'A área de Dados reúne atividades de coleta, organização, análise e apresentação de informações. O objetivo é transformar registros dispersos em conhecimento útil para decisões.',
            'O trabalho pode estar mais próximo da engenharia, preparando bases confiáveis, ou da análise, investigando padrões e comunicando resultados. Em times menores, as duas frentes se misturam.',
        ],
        'onde_atuar' => [
            'Empresas de tecnologia, finanças, varejo e saúde.',
            'Times de produto, marketing e operações.',
            'Órgãos públicos e organizações de pesquisa.',
            'Consultorias especializadas em análise e inteligência de dados.',
        ],
        'conhecimentos' => [
            'Planilhas e organização de bases.',
            'SQL para consultar e cruzar tabelas.',
            'Estatística básica e leitura de gráficos.',
            'Python ou outra linguagem para análise.',
            'Comunicação clara de resultados.',
        ],
        'por_onde_comecar' => [
            'Pratique SQL com uma base pública pequena e perguntas objetivas.',
            'Aprenda a limpar dados repetidos, vazios e fora de formato.',
            'Crie gráficos simples e escreva uma conclusão para cada um.',
            'Monte um pequeno projeto com pergunta, método e resultado.',
        ],
    ],
    'ux-ui' => [
        'nome' => 'UX/UI Design',
        'pastel' => 'menta',
        'resumo' => 'A área que estuda as pessoas e desenha experiências fáceis de entender e usar.',
        'o_que_e' => [
            'UX Design olha para a jornada completa: quem usa, o que precisa, onde encontra dificuldade e como a solução pode ajudar. UI Design cuida da interface visível, como hierarquia, cores, tipografia e componentes.',
            'As duas frentes trabalham juntas com pesquisa, protótipos e testes. O resultado esperado é uma experiência coerente, acessível e alinhada ao que o produto precisa entregar.',
        ],
        'onde_atuar' => [
            'Empresas de produtos digitais e agências de design.',
            'Times de tecnologia, e-commerce e serviços financeiros.',
            'Projetos de governo digital e impacto social.',
            'Consultorias de pesquisa e acessibilidade.',
        ],
        'conhecimentos' => [
            'Pesquisa com pessoas e entrevistas.',
            'Arquitetura da informação e fluxos de navegação.',
            'Wireframes, protótipos e testes de usabilidade.',
            'Hierarquia visual, tipografia e cor.',
            'Acessibilidade e escrita de interface.',
        ],
        'por_onde_comecar' => [
            'Escolha um aplicativo que você usa e anote onde sente dificuldade.',
            'Desenhe o fluxo de uma tarefa simples em papel.',
            'Transforme o desenho em um protótipo navegável.',
            'Peça para duas pessoas tentarem a tarefa e observe sem explicar.',
        ],
    ],
    'seguranca' => [
        'nome' => 'Segurança',
        'pastel' => 'pessego',
        'resumo' => 'A área que protege sistemas, redes e informações contra acessos indevidos e ataques.',
        'o_que_e' => [
            'Segurança da informação reúne práticas para preservar confidencialidade, integridade e disponibilidade dos dados. Isso inclui avaliar riscos, configurar proteções e responder a incidentes.',
            'A atuação é preventiva e investigativa. Profissionais ajudam times a construir sistemas mais seguros, analisam sinais de ataque e explicam recomendações de forma compreensível.',
        ],
        'onde_atuar' => [
            'Empresas de tecnologia, bancos e telecomunicações.',
            'Times de segurança defensiva e resposta a incidentes.',
            'Consultorias de testes de invasão e auditoria.',
            'Órgãos públicos e empresas que tratam dados sensíveis.',
        ],
        'conhecimentos' => [
            'Redes, sistemas operacionais e linha de comando.',
            'Fundamentos de criptografia e autenticação.',
            'Segurança de aplicações web e APIs.',
            'Análise de logs e resposta a incidentes.',
            'Ética, privacidade e comunicação de riscos.',
        ],
        'por_onde_comecar' => [
            'Estude como a web funciona: requisições, servidores e navegador.',
            'Pratique em laboratórios legais e ambientes de treino.',
            'Aprenda a revisar configurações e permissões básicas.',
            'Documente um estudo de caso sem expor dados reais de pessoas.',
        ],
    ],
    'mobile' => [
        'nome' => 'Mobile',
        'pastel' => 'rosa',
        'resumo' => 'A área que cria aplicativos para celular com foco em contexto, desempenho e uso no dia a dia.',
        'o_que_e' => [
            'Mobile é o desenvolvimento de aplicativos para Android e iOS. Pode ser nativo, com ferramentas específicas de cada sistema, ou multiplataforma, compartilhando parte do código.',
            'Além da tela pequena, é preciso lidar com conexão instável, bateria, notificações, permissões e diferentes tamanhos de aparelho. Testar em dispositivos reais faz parte do trabalho.',
        ],
        'onde_atuar' => [
            'Empresas de aplicativos, bancos, saúde e transporte.',
            'Times de produto com aplicativos próprios.',
            'Startups que validam um serviço no celular.',
            'Consultorias de desenvolvimento multiplataforma.',
        ],
        'conhecimentos' => [
            'Uma ferramenta nativa ou multiplataforma.',
            'Layout responsivo e padrões de cada sistema.',
            'Consumo de APIs e armazenamento local.',
            'Testes em aparelhos e depuração.',
            'Publicação e atualização nas lojas de aplicativos.',
        ],
        'por_onde_comecar' => [
            'Escolha uma plataforma e instale o ambiente oficial de desenvolvimento.',
            'Crie um aplicativo pequeno com uma tela e um formulário.',
            'Conecte a tela a uma API simples e trate os estados de erro.',
            'Teste em um aparelho real e publique uma versão de teste.',
        ],
    ],
];

$id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$area = isset($areas[$id]) ? $areas[$id] : null;

if ($area === null) {
    http_response_code(404);
}

$titulo_pagina = $area !== null ? $area['nome'] : 'Área não encontrada';
$pagina_ativa = 'areas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela (dados de exemplo), conforme DESIGN.md §4/§7.5. */
    .voltar {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: var(--esp-4);
        color: var(--cor-texto-suave);
        font-weight: 600;
    }

    .voltar:hover {
        color: var(--cor-primaria);
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: var(--raio-pill);
        color: var(--cor-texto);
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .badge--rosa {
        background: var(--cor-destaque-clara);
    }

    .badge--ceu {
        background: var(--cor-ceu-clara);
    }

    .badge--manteiga {
        background: var(--cor-manteiga-clara);
    }

    .badge--menta {
        background: var(--cor-menta-clara);
    }

    .badge--pessego {
        background: var(--cor-pessego-claro);
    }

    .detalhe-area__cabecalho {
        max-width: 68ch;
        margin-bottom: var(--esp-6);
    }

    .detalhe-area__titulo {
        margin-top: var(--esp-3);
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .detalhe-area__resumo {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
        font-size: 1.125rem;
    }

    .detalhe-area__conteudo,
    .detalhe-area__cta {
        max-width: 68ch;
    }

    .detalhe-area__secao + .detalhe-area__secao {
        margin-top: var(--esp-6);
    }

    .detalhe-area__secao p {
        margin-top: var(--esp-3);
    }

    .detalhe-area__secao ul,
    .detalhe-area__secao ol {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-3);
        padding-left: var(--esp-5);
        list-style-position: outside;
    }

    .detalhe-area__secao ul {
        list-style-type: disc;
    }

    .detalhe-area__secao ol {
        list-style-type: decimal;
    }

    .detalhe-area__secao li::marker {
        color: var(--cor-primaria);
        font-weight: 700;
    }

    .detalhe-area__cta {
        margin-top: var(--esp-7);
    }

    .detalhe-area__cta .btn {
        width: 100%;
    }

    .estado-vazio {
        max-width: 360px;
        margin-inline: auto;
        padding: var(--esp-7) var(--esp-4);
        text-align: center;
    }

    .estado-vazio__texto {
        margin-top: var(--esp-3);
        color: var(--cor-texto-suave);
    }

    .estado-vazio__acao {
        margin-top: var(--esp-5);
    }

    @media (min-width: 768px) {
        .detalhe-area__titulo {
            font-size: 2.5rem;
        }
    }
</style>

<div class="container">
    <?php if ($area === null): ?>
        <section class="estado-vazio" aria-labelledby="titulo-area-nao-encontrada">
            <h1 id="titulo-area-nao-encontrada">Área não encontrada</h1>
            <p class="estado-vazio__texto">Esta área não existe ou o endereço está incompleto.</p>
            <a class="btn btn--primario estado-vazio__acao" href="index.php">Ver todas as áreas</a>
        </section>
    <?php else: ?>
        <a class="voltar" href="index.php">← Voltar para áreas</a>

        <article class="detalhe-area" aria-labelledby="titulo-area">
            <header class="detalhe-area__cabecalho">
                <span class="badge badge--<?php echo e($area['pastel']); ?>"><?php echo e($area['nome']); ?></span>
                <h1 class="detalhe-area__titulo" id="titulo-area"><?php echo e($area['nome']); ?></h1>
                <p class="detalhe-area__resumo"><?php echo e($area['resumo']); ?></p>
            </header>

            <div class="detalhe-area__conteudo">
                <section class="detalhe-area__secao" aria-labelledby="secao-o-que-e">
                    <h2 id="secao-o-que-e">O que é</h2>
                    <?php foreach ($area['o_que_e'] as $paragrafo): ?>
                        <p><?php echo e($paragrafo); ?></p>
                    <?php endforeach; ?>
                </section>

                <section class="detalhe-area__secao" aria-labelledby="secao-onde-atuar">
                    <h2 id="secao-onde-atuar">Onde atuar</h2>
                    <ul>
                        <?php foreach ($area['onde_atuar'] as $item): ?>
                            <li><?php echo e($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="detalhe-area__secao" aria-labelledby="secao-conhecimentos">
                    <h2 id="secao-conhecimentos">Conhecimentos</h2>
                    <ul>
                        <?php foreach ($area['conhecimentos'] as $item): ?>
                            <li><?php echo e($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="detalhe-area__secao" aria-labelledby="secao-por-onde-comecar">
                    <h2 id="secao-por-onde-comecar">Por onde começar</h2>
                    <ol>
                        <?php foreach ($area['por_onde_comecar'] as $passo): ?>
                            <li><?php echo e($passo); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </div>

            <div class="detalhe-area__cta">
                <a class="btn btn--primario" href="<?php echo e($url('trilhas/criar.php?area=' . rawurlencode($id))); ?>">Criar trilha nesta área</a>
            </div>
        </article>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
