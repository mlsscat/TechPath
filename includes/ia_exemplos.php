<?php
declare(strict_types=1);

/*
 * Gerador local de respostas e sugestões do assistente simulado do MVP.
 *
 * Não há chamada a serviço externo nem gravação em banco: as respostas são
 * escolhidas por área, intenção e nível detectados na conversa, e as
 * sugestões ficam apenas na sessão PHP até a tela de revisão. A integração
 * com IA real continua pendente (Fase 6 do PLANO.md). Todo o conteúdo é
 * fictício e em português.
 */

/**
 * Aviso padrão exibido nas telas do fluxo de IA.
 */
function ia_aviso_simulacao(): string
{
    return 'Assistente de exemplo do MVP; a integração com IA real está pendente.';
}

/**
 * Normaliza o texto: minúsculas, sem acentos, sem pontuação e com hífens
 * transformados em espaço ("front-end" vira "front end").
 */
function ia_texto_simples(string $texto): string
{
    $minusculo = mb_strtolower(trim($texto), 'UTF-8');

    $sem_acentos = strtr($minusculo, [
        'á' => 'a',
        'à' => 'a',
        'â' => 'a',
        'ã' => 'a',
        'ä' => 'a',
        'é' => 'e',
        'è' => 'e',
        'ê' => 'e',
        'ë' => 'e',
        'í' => 'i',
        'ì' => 'i',
        'î' => 'i',
        'ï' => 'i',
        'ó' => 'o',
        'ò' => 'o',
        'ô' => 'o',
        'õ' => 'o',
        'ö' => 'o',
        'ú' => 'u',
        'ù' => 'u',
        'û' => 'u',
        'ü' => 'u',
        'ç' => 'c',
        'ñ' => 'n',
    ]);

    $sem_tracos = str_replace(['-', '–', '—', '_', '/'], ' ', $sem_acentos);
    $limpo = preg_replace('/[^a-z0-9\s]/', ' ', $sem_tracos);

    if ($limpo === null) {
        $limpo = $sem_tracos;
    }

    $espacos = preg_replace('/\s+/', ' ', $limpo);

    if ($espacos === null) {
        $espacos = $limpo;
    }

    return trim($espacos);
}

/**
 * Confere se um termo (palavra ou expressão) aparece no texto normalizado.
 */
function ia_contem_termo(string $texto_normalizado, string $termo): bool
{
    $termo_normalizado = ia_texto_simples($termo);

    if ($texto_normalizado === '' || $termo_normalizado === '') {
        return false;
    }

    return strpos(' ' . $texto_normalizado . ' ', ' ' . $termo_normalizado . ' ') !== false;
}

/**
 * Dicionário de áreas e sinônimos usado para detectar o assunto da conversa.
 *
 * @return array<string, array{nome: string, termos: array<int, string>}>
 */
function ia_dicionario_areas(): array
{
    return [
        'frontend' => [
            'nome' => 'Frontend',
            'termos' => [
                'frontend', 'front end', 'front', 'web', 'html', 'css',
                'javascript', 'js', 'site', 'interface', 'pagina', 'paginas',
            ],
        ],
        'dados' => [
            'nome' => 'Dados',
            'termos' => [
                'dados', 'dado', 'python', 'sql', 'banco', 'analise',
                'analisar', 'planilha', 'estatistica', 'relatorio', 'dashboard',
            ],
        ],
        'design' => [
            'nome' => 'Design',
            'termos' => [
                'design', 'ux', 'ui', 'figma', 'prototipo', 'prototipos',
                'experiencia', 'experiencias', 'layout', 'tipografia', 'cores',
            ],
        ],
        'backend' => [
            'nome' => 'Backend',
            'termos' => [
                'backend', 'back end', 'back', 'php', 'api', 'servidor',
                'servidores', 'node',
            ],
        ],
        'seguranca' => [
            'nome' => 'Segurança',
            'termos' => [
                'seguranca', 'senha', 'senhas', 'criptografia',
                'vulnerabilidade', 'autenticacao', 'phishing',
            ],
        ],
        'mobile' => [
            'nome' => 'Mobile',
            'termos' => ['mobile', 'celular', 'aplicativo', 'app'],
        ],
    ];
}

/**
 * Detecta a área citada em um texto já normalizado.
 */
function ia_detectar_area(string $texto): string
{
    $normalizado = ia_texto_simples($texto);
    $areas = ia_dicionario_areas();

    foreach ($areas as $chave => $dados) {
        foreach ($dados['termos'] as $termo) {
            if (ia_contem_termo($normalizado, $termo)) {
                return $chave;
            }
        }
    }

    return '';
}

/**
 * Converte um nível detectado para o rótulo exibido na interface.
 */
function ia_rotulo_nivel(string $nivel): string
{
    $rotulos = [
        'iniciante' => 'iniciante',
        'intermediario' => 'intermediário',
        'avancado' => 'avançado',
    ];

    return isset($rotulos[$nivel]) ? $rotulos[$nivel] : '';
}

/**
 * Detecta o nível de conhecimento citado na conversa.
 */
function ia_detectar_nivel(string $texto): string
{
    $normalizado = ia_texto_simples($texto);

    $niveis = [
        'iniciante' => [
            'iniciante', 'iniciantes', 'comecando', 'comecar', 'zero',
            'basico', 'basica', 'nunca programei', 'primeiro contato',
        ],
        'intermediario' => [
            'intermediario', 'intermediaria', 'medio', 'media',
            'alguma base', 'ja estudei', 'ja conheco',
        ],
        'avancado' => [
            'avancado', 'avancada', 'experiente', 'profissional',
            'muita experiencia',
        ],
    ];

    foreach ($niveis as $nivel => $termos) {
        foreach ($termos as $termo) {
            if (ia_contem_termo($normalizado, $termo)) {
                return $nivel;
            }
        }
    }

    return '';
}

/**
 * Detecta a intenção principal da mensagem.
 */
function ia_detectar_intencao(string $texto): string
{
    $normalizado = ia_texto_simples($texto);

    $termos_plano = [
        'por onde comecar', 'onde comecar', 'como comecar',
        'primeiro passo', 'primeiros passos', 'o que estudar primeiro',
        'qual caminho', 'qual ordem', 'roteiro de estudos', 'plano de estudos',
    ];

    foreach ($termos_plano as $termo) {
        if (strpos($normalizado, $termo) !== false) {
            return 'plano';
        }
    }

    $termos_pratica = [
        'praticar', 'pratica', 'exercicio', 'exercicios', 'projeto',
        'mao na massa', 'treinar',
    ];

    foreach ($termos_pratica as $termo) {
        if (ia_contem_termo($normalizado, $termo)) {
            return 'pratica';
        }
    }

    $termos_teoria = [
        'teoria', 'conceito', 'conceitos', 'fundamento', 'fundamentos',
        'entender melhor',
    ];

    foreach ($termos_teoria as $termo) {
        if (ia_contem_termo($normalizado, $termo)) {
            return 'teoria';
        }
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
            'de estudo para a área de ' . $area . '. Você pode escolher uma sugestão ' .
            'rápida abaixo ou contar o que quer aprender.';
    }

    return 'Olá! Sou um assistente de exemplo do MVP. Posso ajudar com ideias de ' .
        'estudo. Escolha uma sugestão rápida abaixo ou conte qual área quer explorar.';
}

/**
 * Catálogo fictício de atividades por área (seis itens para permitir variação).
 *
 * @return array<string, array<int, array{titulo: string, descricao: string}>>
 */
function ia_catalogo_completo(): array
{
    return [
        'frontend' => [
            [
                'titulo' => 'HTML: estrutura semântica',
                'descricao' => 'Monte uma página pequena com header, main, nav e footer.',
            ],
            [
                'titulo' => 'CSS: layout e cores',
                'descricao' => 'Estilize um cartão simples praticando espaçamento, cores e tipografia.',
            ],
            [
                'titulo' => 'JavaScript: primeira interação',
                'descricao' => 'Use eventos e DOM para atualizar um texto ou criar um contador.',
            ],
            [
                'titulo' => 'HTML: formulário acessível',
                'descricao' => 'Crie um formulário com labels associados e validação básica.',
            ],
            [
                'titulo' => 'CSS: responsividade mobile-first',
                'descricao' => 'Adapte uma página para celular e computador usando media queries.',
            ],
            [
                'titulo' => 'JavaScript: lista de tarefas',
                'descricao' => 'Adicione, marque e remova itens de uma lista simples na página.',
            ],
        ],
        'dados' => [
            [
                'titulo' => 'Planilha: organizar dados fictícios',
                'descricao' => 'Monte uma planilha com colunas claras e alguns registros de exemplo.',
            ],
            [
                'titulo' => 'Python: primeiros passos',
                'descricao' => 'Pratique variáveis, listas e repetições com exercícios curtos.',
            ],
            [
                'titulo' => 'SQL: consultas básicas',
                'descricao' => 'Use SELECT, filtros e ordenação em uma tabela pequena.',
            ],
            [
                'titulo' => 'Estatística: média e gráficos',
                'descricao' => 'Calcule uma média simples e escolha um gráfico adequado.',
            ],
            [
                'titulo' => 'Análise: perguntas e conclusão',
                'descricao' => 'Formule uma pergunta e escreva uma conclusão curta com base nos dados.',
            ],
            [
                'titulo' => 'Banco de dados: tabelas e relações',
                'descricao' => 'Desenhe duas tabelas relacionadas antes de criar as consultas.',
            ],
        ],
        'design' => [
            [
                'titulo' => 'UX: entender o problema',
                'descricao' => 'Liste quem usa, o que precisa e um obstáculo em uma tela simples.',
            ],
            [
                'titulo' => 'UI: hierarquia tipográfica',
                'descricao' => 'Organize título, texto e ação principal com tamanhos e pesos diferentes.',
            ],
            [
                'titulo' => 'Cores e contraste acessível',
                'descricao' => 'Monte uma paleta com contraste suficiente para texto e botões.',
            ],
            [
                'titulo' => 'Figma: primeiro protótipo',
                'descricao' => 'Desenhe uma tela no Figma e conecte duas telas em um fluxo curto.',
            ],
            [
                'titulo' => 'Prototipação: fluxo de cadastro',
                'descricao' => 'Simule entrar, preencher um formulário e ver uma confirmação.',
            ],
            [
                'titulo' => 'Teste de usabilidade simples',
                'descricao' => 'Peça para alguém realizar uma tarefa e anote onde teve dúvida.',
            ],
        ],
        'backend' => [
            [
                'titulo' => 'Lógica: fluxo de um formulário',
                'descricao' => 'Receba poucos campos e devolva uma mensagem organizada.',
            ],
            [
                'titulo' => 'HTTP: requisições e respostas',
                'descricao' => 'Explore método, status e cabeçalhos em uma pequena rota local.',
            ],
            [
                'titulo' => 'Banco: modelar uma tabela de tarefas',
                'descricao' => 'Defina campos, status e relacionamentos antes de criar o banco.',
            ],
            [
                'titulo' => 'API: primeiro endpoint JSON',
                'descricao' => 'Crie uma rota que devolva uma lista fictícia em JSON.',
            ],
            [
                'titulo' => 'Validação de dados no servidor',
                'descricao' => 'Confira campos obrigatórios e devolva erros amigáveis.',
            ],
            [
                'titulo' => 'Autenticação: entender sessão',
                'descricao' => 'Estude como login e cookie mantêm a usuária identificada.',
            ],
        ],
        'seguranca' => [
            [
                'titulo' => 'Senhas: fortes e com hash',
                'descricao' => 'Compare senhas fracas e fortes e entenda o papel do hash.',
            ],
            [
                'titulo' => 'Permissões de arquivos',
                'descricao' => 'Entenda leitura, escrita e execução em um ambiente de teste.',
            ],
            [
                'titulo' => 'Identificar sinais de phishing',
                'descricao' => 'Analise mensagens de exemplo e liste os indícios de golpe.',
            ],
            [
                'titulo' => 'HTTPS e certificados',
                'descricao' => 'Entenda o que o cadeado protege e o que ele não garante.',
            ],
            [
                'titulo' => 'Autenticação em duas etapas',
                'descricao' => 'Simule um segundo fator em um fluxo fictício de login.',
            ],
            [
                'titulo' => 'Checklist de privacidade',
                'descricao' => 'Revise quais dados uma tela realmente precisa pedir.',
            ],
        ],
        'mobile' => [
            [
                'titulo' => 'Mobile: esboçar uma tela única',
                'descricao' => 'Organize título, conteúdo e ação principal pensando no celular.',
            ],
            [
                'titulo' => 'Fluxo curto de navegação',
                'descricao' => 'Simule ir da tela inicial até uma confirmação simples.',
            ],
            [
                'titulo' => 'Alvos de toque e leitura',
                'descricao' => 'Confira tamanhos mínimos e contraste em uma tela pequena.',
            ],
            [
                'titulo' => 'Layout responsivo no celular',
                'descricao' => 'Teste uma tela em 360px e ajuste espaçamentos.',
            ],
            [
                'titulo' => 'Formulário mobile simples',
                'descricao' => 'Crie poucos campos com teclado adequado para cada tipo.',
            ],
            [
                'titulo' => 'Teste com alguém usando o celular',
                'descricao' => 'Observe uma tarefa curta e anote onde aparecem dúvidas.',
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
            [
                'titulo' => 'Fazer um resumo de 5 linhas',
                'descricao' => 'Explique o conteúdo estudado como se fosse para uma colega.',
            ],
            [
                'titulo' => 'Listar dúvidas para revisar',
                'descricao' => 'Anote o que não ficou claro e escolha uma pergunta para investigar.',
            ],
            [
                'titulo' => 'Montar um mini projeto de estudo',
                'descricao' => 'Transforme o conceito em uma entrega curta que dê para mostrar.',
            ],
        ],
    ];
}

/**
 * Mantém o acesso ao catálogo por chave (retorna até três itens).
 *
 * @return array<int, array{titulo: string, descricao: string}>
 */
function ia_catalogo_sugestoes(string $chave, int $deslocamento = 0): array
{
    $catalogo = ia_catalogo_completo();

    if (!isset($catalogo[$chave])) {
        $chave = 'geral';
    }

    $itens = $catalogo[$chave];
    $total = count($itens);
    $sugestoes = [];

    if ($total === 0) {
        return $sugestoes;
    }

    for ($i = 0; $i < 3; $i++) {
        $indice = ($deslocamento + $i) % $total;

        if ($indice < 0) {
            $indice += $total;
        }

        $sugestoes[] = $itens[$indice];
    }

    return $sugestoes;
}

/**
 * Escolhe três sugestões específicas da área, variando por nível, intenção
 * e turno para não repetir sempre o mesmo conjunto.
 *
 * @return array<int, array{titulo: string, descricao: string}>
 */
function ia_sugestoes_area(
    string $area,
    string $nivel = '',
    int $deslocamento = 0
): array {
    $catalogo = ia_catalogo_completo();

    if (!isset($catalogo[$area])) {
        $area = 'geral';
    }

    $inicio = 0;

    if ($nivel === 'intermediario') {
        $inicio += 1;
    } elseif ($nivel === 'avancado') {
        $inicio += 2;
    }

    $inicio += $deslocamento;

    return ia_catalogo_sugestoes($area, $inicio);
}

/**
 * Monta uma lista numerada de sugestões para exibir no chat.
 */
function ia_formatar_sugestoes(array $sugestoes): string
{
    $linhas = [];
    $numero = 1;

    foreach ($sugestoes as $sugestao) {
        $linhas[] = $numero . '. ' . (string) $sugestao['titulo'] .
            ' — ' . (string) $sugestao['descricao'];
        $numero++;
    }

    return implode("\n", $linhas);
}

/**
 * Plano curto em três passos por área.
 *
 * @return array<int, string>
 */
function ia_plano_area(string $area): array
{
    $planos = [
        'frontend' => [
            'Comece pelo HTML semântico: crie uma página com header, main e footer.',
            'Pratique CSS: estilize um cartão simples com layout, cores e tipografia.',
            'Adicione JavaScript: faça um botão ou contador responder a eventos.',
        ],
        'dados' => [
            'Comece organizando uma planilha com dados fictícios e colunas claras.',
            'Aprenda o básico de Python ou SQL para filtrar e ordenar informações.',
            'Monte um gráfico simples e escreva uma conclusão curta sobre os dados.',
        ],
        'design' => [
            'Comece pelos fundamentos de UX/UI: quem usa, o que precisa e hierarquia visual.',
            'Desenhe um protótipo simples no Figma com uma tela principal e um fluxo curto.',
            'Faça um teste de usabilidade com alguém e ajuste o que gerar dúvida.',
        ],
        'backend' => [
            'Comece pela lógica: entenda como um formulário envia e recebe dados.',
            'Estude requisições HTTP e crie uma rota local simples.',
            'Pratique modelagem de banco e devolva uma resposta em JSON.',
        ],
        'seguranca' => [
            'Comece por senhas fortes, hash e o papel do HTTPS.',
            'Estude permissões de arquivos e autenticação em um ambiente de teste.',
            'Pratique reconhecer phishing e revisar a privacidade dos dados pedidos.',
        ],
        'mobile' => [
            'Comece esboçando uma tela única pensada para o celular.',
            'Estude alvos de toque, leitura e um fluxo curto de navegação.',
            'Teste a interface em 360px e ajuste o que ficar apertado.',
        ],
        'geral' => [
            'Escolha uma área para explorar: Frontend, Dados ou Design.',
            'Estude um conceito curto por 20 a 30 minutos e resuma em três pontos.',
            'Faça um exercício pequeno para aplicar o que aprendeu e anote as dúvidas.',
        ],
    ];

    if (isset($planos[$area])) {
        return $planos[$area];
    }

    return $planos['geral'];
}

/**
 * Escolhe uma variante de texto diferente da última resposta do assistente.
 *
 * @param array<int, string> $variantes
 */
function ia_escolher_variante(array $variantes, int $indice, string $ultima): string
{
    $total = count($variantes);

    if ($total === 0) {
        return '';
    }

    $inicio = $indice % $total;

    if ($inicio < 0) {
        $inicio += $total;
    }

    for ($i = 0; $i < $total; $i++) {
        $candidata = $variantes[($inicio + $i) % $total];

        if ($candidata !== $ultima) {
            return $candidata;
        }
    }

    return $variantes[$inicio];
}

/**
 * Junta as mensagens anteriores da usuária e o contexto para detectar área
 * e nível ao longo da conversa.
 *
 * @return array{area: string, nivel: string, turno: int, ultima: string, area_trilha: string}
 */
function ia_ler_contexto_conversa(array $contexto): array
{
    $textos = [];
    $turno = 0;
    $ultima = '';
    $mensagens = isset($contexto['mensagens']) && is_array($contexto['mensagens'])
        ? $contexto['mensagens']
        : [];

    foreach ($mensagens as $item) {
        if (!is_array($item) || !isset($item['texto'])) {
            continue;
        }

        $papel = isset($item['papel']) ? $item['papel'] : '';

        if ($papel === 'usuaria') {
            $textos[] = (string) $item['texto'];
        } elseif ($papel === 'assistente') {
            $turno++;
            $ultima = (string) $item['texto'];
        }
    }

    $area = ia_detectar_area(implode(' ', $textos));
    $nivel = ia_detectar_nivel(implode(' ', $textos));
    $area_trilha = isset($contexto['area'])
        ? ia_detectar_area((string) $contexto['area'])
        : '';
    $nivel_trilha = isset($contexto['nivel'])
        ? ia_detectar_nivel((string) $contexto['nivel'])
        : '';

    if ($nivel === '' && $nivel_trilha !== '') {
        $nivel = $nivel_trilha;
    }

    if (isset($contexto['ultima_resposta']) && is_string($contexto['ultima_resposta'])) {
        $ultima = $contexto['ultima_resposta'];
    }

    if (isset($contexto['turno']) && is_int($contexto['turno'])) {
        $turno = $contexto['turno'];
    }

    return [
        'area' => $area,
        'nivel' => $nivel,
        'turno' => $turno,
        'ultima' => $ultima,
        'area_trilha' => $area_trilha,
        '_textos' => $textos,
    ];
}

/**
 * Processa a mensagem da usuária e devolve a resposta do assistente, a área
 * e o nível detectados e até três sugestões para guardar na sessão.
 *
 * @return array{resposta: string, area: string, nivel: string, sugestoes: array<int, array{titulo: string, descricao: string}>}
 */
function ia_responder_conversa(string $mensagem, array $contexto = []): array
{
    $normalizada = ia_texto_simples($mensagem);
    $estado = ia_ler_contexto_conversa($contexto);
    $textos = isset($estado['_textos']) && is_array($estado['_textos'])
        ? $estado['_textos']
        : [];
    $textos[] = $mensagem;

    $texto_conversa = implode(' ', $textos);
    $area = ia_detectar_area($texto_conversa);
    $nivel = ia_detectar_nivel($texto_conversa);

    if ($nivel === '' && $estado['nivel'] !== '') {
        $nivel = $estado['nivel'];
    }

    $area_trilha = $estado['area_trilha'];
    $turno = $estado['turno'];
    $ultima = $estado['ultima'];
    $intencao = ia_detectar_intencao($normalizada);
    $areas_dicionario = ia_dicionario_areas();

    if ($intencao === 'plano') {
        $area_plano = $area !== '' ? $area : $area_trilha;

        if ($area_plano !== '' && isset($areas_dicionario[$area_plano])) {
            $nome_area = $areas_dicionario[$area_plano]['nome'];
        } else {
            $nome_area = '';
            $area_plano = '';
        }

        $passos = ia_plano_area($area_plano);
        $total_passos = count($passos);
        $intros = [
            $nome_area !== ''
                ? 'Um caminho curto para começar em ' . $nome_area . ':'
                : 'Um caminho curto para começar:',
            $nome_area !== ''
                ? 'Sugiro este plano em três passos para ' . $nome_area . ':'
                : 'Sugiro este plano em três passos:',
            $nome_area !== ''
                ? 'Você pode seguir nesta ordem em ' . $nome_area . ':'
                : 'Você pode seguir nesta ordem:',
        ];
        $intro = ia_escolher_variante($intros, $turno, '');
        $linhas = [$intro];

        for ($i = 0; $i < $total_passos; $i++) {
            $linhas[] = ($i + 1) . '. ' . $passos[$i];
        }

        $resposta = implode("\n", $linhas);

        if ($resposta === $ultima) {
            $outra_intro = ia_escolher_variante($intros, $turno + 1, $intro);
            $linhas[0] = $outra_intro;
            $resposta = implode("\n", $linhas);
        }

        $sugestoes = $area_plano !== ''
            ? ia_sugestoes_area($area_plano, $nivel, $turno)
            : [];

        return [
            'resposta' => $resposta,
            'area' => $area_plano,
            'nivel' => $nivel,
            'sugestoes' => $sugestoes,
        ];
    }

    if ($area !== '') {
        $nome_area = isset($areas_dicionario[$area])
            ? $areas_dicionario[$area]['nome']
            : $area;
        $nivel_rotulo = ia_rotulo_nivel($nivel);
        $foco = '';

        if ($intencao === 'pratica') {
            $foco = ' com foco em prática';
        } elseif ($intencao === 'teoria') {
            $foco = ' para entender os fundamentos';
        }

        $com_nivel = $nivel_rotulo !== ''
            ? ', no nível ' . $nivel_rotulo
            : '';
        $titulo_contexto = 'Para ' . $nome_area . $com_nivel . $foco;
        $intros = [
            $titulo_contexto . ', estas são boas próximas atividades:',
            'Ótimas ideias para ' . $nome_area . $com_nivel . $foco . ':',
            'Em ' . $nome_area . $com_nivel . $foco . ', você pode seguir por aqui:',
        ];

        $deslocamento_intencao = 0;

        if ($intencao === 'pratica') {
            $deslocamento_intencao = 3;
        } elseif ($intencao === 'teoria') {
            $deslocamento_intencao = 1;
        } elseif ($intencao === 'plano') {
            $deslocamento_intencao = 0;
        }

        $tentativa = 0;
        $resposta = '';
        $sugestoes = [];

        do {
            $intro = ia_escolher_variante($intros, $turno + $tentativa, '');
            $sugestoes = ia_sugestoes_area(
                $area,
                $nivel,
                $deslocamento_intencao + $turno + $tentativa
            );
            $resposta = $intro . "\n" . ia_formatar_sugestoes($sugestoes);

            if ($nivel === '' && $turno === 0 && $tentativa === 0) {
                $resposta .= "\n\nSe quiser, conte seu nível (iniciante, intermediário ou avançado).";
            }

            $tentativa++;
        } while ($resposta === $ultima && $tentativa < 8);

        return [
            'resposta' => $resposta,
            'area' => $area,
            'nivel' => $nivel,
            'sugestoes' => $sugestoes,
        ];
    }

    $perguntas = [
        'Qual área te interessa: Frontend, Dados ou Design?',
        'Para eu sugerir algo útil, me diga uma área: Frontend, Dados ou Design.',
        'Escolha uma área para começarmos: 1) Frontend 2) Dados 3) Design.',
    ];

    if ($intencao === 'pratica') {
        $perguntas = [
            'Qual área você quer praticar: Frontend, Dados ou Design?',
            'Me diga a área da prática: Frontend, Dados ou Design.',
            'Para escolher um exercício, informe a área: Frontend, Dados ou Design.',
        ];
    } elseif ($intencao === 'teoria') {
        $perguntas = [
            'Qual área você quer entender melhor: Frontend, Dados ou Design?',
            'Me diga a área para eu explicar os fundamentos: Frontend, Dados ou Design.',
            'Para estudar a teoria, escolha uma área: Frontend, Dados ou Design.',
        ];
    }

    if ($nivel !== '') {
        $nivel_rotulo = ia_rotulo_nivel($nivel);
        $com_prefixo = [];

        foreach ($perguntas as $pergunta) {
            $com_prefixo[] = 'Entendi, nível ' . $nivel_rotulo . '! ' . $pergunta;
        }

        $perguntas = $com_prefixo;
    }

    $resposta = ia_escolher_variante($perguntas, $turno, $ultima);

    if ($resposta === $ultima) {
        $resposta = $perguntas[($turno + 1) % count($perguntas)];
    }

    return [
        'resposta' => $resposta,
        'area' => '',
        'nivel' => $nivel,
        'sugestoes' => [],
    ];
}

/**
 * Mantém a API antiga: devolve apenas o texto da resposta do assistente.
 */
function ia_responder_assistente(string $mensagem, array $contexto = []): string
{
    $resultado = ia_responder_conversa($mensagem, $contexto);

    return $resultado['resposta'];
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
    $area = ia_detectar_area($texto);
    $nivel = ia_detectar_nivel($texto);

    if ($area === '' && isset($contexto['area']) && (string) $contexto['area'] !== '') {
        $area = ia_detectar_area((string) $contexto['area']);
    }

    if ($nivel === '' && isset($contexto['nivel']) && (string) $contexto['nivel'] !== '') {
        $nivel = ia_detectar_nivel((string) $contexto['nivel']);
    }

    if ($area === '') {
        $area = 'geral';
    }

    return ia_sugestoes_area($area, $nivel, 0);
}
