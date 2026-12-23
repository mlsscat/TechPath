<?php
declare(strict_types=1);

/*
 * Gerador local de respostas e sugestões do assistente simulado do MVP.
 *
 * Não há chamada a serviço externo nem gravação em banco: as respostas são
 * escolhidas por palavras-chave e as sugestões ficam apenas na sessão PHP
 * até a tela de revisão. A integração com IA real continua pendente (Fase 6
 * do PLANO.md). Todo o conteúdo é fictício e em português.
 */

/**
 * Aviso padrão exibido nas telas do fluxo de IA.
 */
function ia_aviso_simulacao(): string
{
    return 'Assistente de exemplo do MVP; a integração com IA real está pendente.';
}

/**
 * Converte o texto para minúsculas sem acentos, facilitando a comparação
 * simples de palavras-chave.
 */
function ia_texto_simples(string $texto): string
{
    $minusculo = mb_strtolower(trim($texto), 'UTF-8');

    return strtr($minusculo, [
        'á' => 'a',
        'à' => 'a',
        'â' => 'a',
        'ã' => 'a',
        'é' => 'e',
        'ê' => 'e',
        'í' => 'i',
        'ó' => 'o',
        'ô' => 'o',
        'õ' => 'o',
        'ú' => 'u',
        'ü' => 'u',
        'ç' => 'c',
    ]);
}

/**
 * Descobre o tema principal citado na mensagem ou, se não houver palavra
 * explícita, usa a área da trilha como contexto.
 */
function ia_detectar_tema(
    string $texto,
    array $contexto = [],
    bool $usar_contexto = true
): string {
    $temas = [
        'frontend' => ['frontend', 'html', 'css', 'javascript', 'pagina', 'site', 'web'],
        'backend' => ['backend', 'php', 'api', 'servidor', 'banco de dados'],
        'seguranca' => ['seguranca', 'senha', 'criptografia', 'vulnerabilidade'],
        'mobile' => ['mobile', 'celular', 'aplicativo', 'app'],
        'design' => ['design', 'ux', 'ui', 'prototipo', 'tipografia'],
        'dados' => ['dados', 'planilha', 'sql', 'estatistica', 'analise', 'grafico'],
    ];

    $normalizado = ia_texto_simples($texto);

    foreach ($temas as $tema => $palavras) {
        foreach ($palavras as $palavra) {
            if (strpos($normalizado, $palavra) !== false) {
                return $tema;
            }
        }
    }

    $area = isset($contexto['area']) ? ia_texto_simples((string) $contexto['area']) : '';

    if ($usar_contexto && $area !== '') {
        foreach ($temas as $tema => $palavras) {
            foreach ($palavras as $palavra) {
                if (strpos($area, $palavra) !== false) {
                    return $tema;
                }
            }
        }
    }

    return 'geral';
}

/**
 * Identifica a intenção geral da mensagem (início, prática ou teoria).
 */
function ia_detectar_intencao(string $texto): string
{
    $normalizado = ia_texto_simples($texto);

    if (
        strpos($normalizado, 'como comecar') !== false ||
        strpos($normalizado, 'comecar') !== false ||
        strpos($normalizado, 'iniciar') !== false ||
        strpos($normalizado, 'primeiro passo') !== false
    ) {
        return 'inicio';
    }

    if (
        strpos($normalizado, 'pratica') !== false ||
        strpos($normalizado, 'praticar') !== false ||
        strpos($normalizado, 'exercicio') !== false ||
        strpos($normalizado, 'projeto') !== false
    ) {
        return 'pratica';
    }

    if (
        strpos($normalizado, 'teoria') !== false ||
        strpos($normalizado, 'conceito') !== false ||
        strpos($normalizado, 'fundamento') !== false
    ) {
        return 'teoria';
    }

    return '';
}

/**
 * Primeira mensagem exibida ao abrir o chat.
 */
function ia_mensagem_inicial(array $contexto = []): string
{
    $area = isset($contexto['area']) ? trim((string) $contexto['area']) : '';

    if ($area !== '') {
        return 'Olá! Sou um assistente de exemplo do MVP. Posso ajudar com ideias ' .
            'de estudo para a área de ' . $area . '. O que você quer aprender ou ' .
            'praticar primeiro?';
    }

    return 'Olá! Sou um assistente de exemplo do MVP. Posso ajudar com ideias de ' .
        'estudo. Conte qual área ou assunto você quer aprender ou praticar primeiro.';
}

/**
 * Monta uma resposta curta do assistente simulado para a mensagem da usuária.
 */
function ia_responder_assistente(string $mensagem, array $contexto = []): string
{
    $tema = ia_detectar_tema($mensagem, $contexto, false);
    $intencao = ia_detectar_intencao($mensagem);

    $respostas_tema = [
        'frontend' => 'Para Frontend, comece pelo HTML semântico e depois pratique CSS em uma página pequena. Deixe o JavaScript para quando a estrutura e o estilo estiverem claros.',
        'backend' => 'No Backend, comece pela lógica de programação, formulários e requisições simples. Depois avance para banco de dados e boas práticas de segurança.',
        'seguranca' => 'Em Segurança, estude fundamentos de senhas, permissões e HTTPS antes de ferramentas específicas. Praticar em ambientes de teste ajuda a fixar os conceitos.',
        'mobile' => 'Em Mobile, comece por uma tela única e um fluxo curto de navegação. Valide a experiência em um celular real antes de ampliar o projeto.',
        'design' => 'Em UX/UI Design, comece por layout, contraste e tipografia em uma tela simples. Teste suas escolhas com alguém e ajuste o que não ficar claro.',
        'dados' => 'Em Dados, vale começar entendendo planilhas e as perguntas que você quer responder. Depois pratique consultas simples e visualizações antes de ferramentas mais complexas.',
    ];

    $respostas_intencao = [
        'inicio' => 'Um bom começo é escolher um objetivo pequeno, estudar o conceito por 20 a 30 minutos e praticar logo em seguida. Se puder, conte qual área te interessa para eu sugerir atividades mais específicas.',
        'pratica' => 'Praticar em projetos pequenos ajuda a fixar o conteúdo. Escolha uma entrega curta, faça no seu ritmo e anote o que travou para revisar depois.',
        'teoria' => 'Estudar a teoria funciona melhor em blocos curtos: leia ou assista, resuma em três pontos e tente explicar com suas palavras. Depois transforme isso em uma prática pequena.',
    ];

    if ($tema !== 'geral' && isset($respostas_tema[$tema])) {
        $resposta = $respostas_tema[$tema];
    } elseif ($intencao !== '' && isset($respostas_intencao[$intencao])) {
        $resposta = $respostas_intencao[$intencao];
    } else {
        return 'Ainda não reconheci um assunto específico. Tente reformular citando a área ' .
            '(frontend, dados, design), o formato (teoria ou prática) ou o que você quer ' .
            'conseguir primeiro.';
    }

    if ($intencao === 'pratica') {
        $resposta .= ' Uma boa forma de fixar é fazer um exercício curto logo depois de estudar.';
    } elseif ($intencao === 'teoria') {
        $resposta .= ' Anote em três pontos o que entendeu antes de partir para a prática.';
    } elseif ($intencao === 'inicio') {
        $resposta .= ' Comece pequeno e aumente o desafio aos poucos.';
    }

    return $resposta;
}

/**
 * Catálogo fictício de sugestões de atividades por tema e intenção.
 *
 * @return array<int, array{titulo: string, descricao: string}>
 */
function ia_catalogo_sugestoes(string $chave): array
{
    $catalogo = [
        'frontend' => [
            [
                'titulo' => 'Montar uma página HTML semântica',
                'descricao' => 'Estruture uma página simples com header, main, nav e footer.',
            ],
            [
                'titulo' => 'Estilizar um cartão com CSS',
                'descricao' => 'Pratique espaçamento, cores e tipografia em um componente pequeno.',
            ],
            [
                'titulo' => 'Criar um contador com JavaScript',
                'descricao' => 'Use eventos e DOM para atualizar um número na página.',
            ],
        ],
        'backend' => [
            [
                'titulo' => 'Praticar lógica com um formulário simples',
                'descricao' => 'Receba poucos campos e devolva uma mensagem organizada.',
            ],
            [
                'titulo' => 'Entender requisições e respostas HTTP',
                'descricao' => 'Explore método, status e cabeçalhos em uma pequena rota local.',
            ],
            [
                'titulo' => 'Modelar uma tabela de tarefas',
                'descricao' => 'Pense nos campos, nos status e nos relacionamentos antes de criar o banco.',
            ],
        ],
        'seguranca' => [
            [
                'titulo' => 'Revisar boas práticas de senhas',
                'descricao' => 'Compare senhas fracas e fortes e entenda o papel do hash.',
            ],
            [
                'titulo' => 'Estudar permissões de arquivos',
                'descricao' => 'Entenda leitura, escrita e execução em um ambiente de teste.',
            ],
            [
                'titulo' => 'Identificar sinais de phishing',
                'descricao' => 'Analise mensagens de exemplo e liste os indícios de golpe.',
            ],
        ],
        'mobile' => [
            [
                'titulo' => 'Esboçar uma tela única no papel',
                'descricao' => 'Organize título, conteúdo e ação principal pensando no celular.',
            ],
            [
                'titulo' => 'Testar um fluxo curto de navegação',
                'descricao' => 'Simule ir da tela inicial até uma confirmação simples.',
            ],
            [
                'titulo' => 'Revisar alvos de toque e leitura',
                'descricao' => 'Confira tamanhos mínimos e contraste em uma tela pequena.',
            ],
        ],
        'design' => [
            [
                'titulo' => 'Redesenhar uma tela com foco em clareza',
                'descricao' => 'Reorganize título, texto e botão principal em uma coluna.',
            ],
            [
                'titulo' => 'Montar uma paleta acessível',
                'descricao' => 'Escolha cores com bom contraste para texto e ações.',
            ],
            [
                'titulo' => 'Fazer um teste simples de usabilidade',
                'descricao' => 'Peça para alguém realizar uma tarefa e anote onde travou.',
            ],
        ],
        'dados' => [
            [
                'titulo' => 'Organizar uma planilha de exemplo',
                'descricao' => 'Crie colunas claras e registre dados fictícios de estudo.',
            ],
            [
                'titulo' => 'Praticar consultas SQL básicas',
                'descricao' => 'Use SELECT, filtros e ordenação em uma tabela pequena.',
            ],
            [
                'titulo' => 'Montar um gráfico simples',
                'descricao' => 'Escolha um tipo de gráfico adequado e escreva uma conclusão curta.',
            ],
        ],
        'geral' => [
            [
                'titulo' => 'Revisar um conceito em 20 minutos',
                'descricao' => 'Escolha um assunto curto e escreva três pontos principais com suas palavras.',
            ],
            [
                'titulo' => 'Praticar com um exercício pequeno',
                'descricao' => 'Aplique o que estudou em uma tarefa curta e anote as dúvidas.',
            ],
            [
                'titulo' => 'Planejar a próxima sessão de estudo',
                'descricao' => 'Defina um objetivo simples e o primeiro passo para começar.',
            ],
        ],
    ];

    if (isset($catalogo[$chave])) {
        return $catalogo[$chave];
    }

    return $catalogo['geral'];
}

/**
 * Monta três sugestões de atividades a partir das mensagens da conversa e
 * do contexto da trilha (área/nível, quando houver).
 *
 * @param array<int, string> $mensagens_usuaria
 * @param array{area?: string, nivel?: string} $contexto
 * @return array<int, array{titulo: string, descricao: string}>
 */
function ia_gerar_sugestoes(array $mensagens_usuaria, array $contexto = []): array
{
    $texto = implode(' ', $mensagens_usuaria);
    $tema = ia_detectar_tema($texto, $contexto);

    return ia_catalogo_sugestoes($tema);
}
