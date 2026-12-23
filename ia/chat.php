<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/classes/Trilha.php';
require_once __DIR__ . '/../includes/ia_exemplos.php';

/*
 * T13 — Assistente/chat (DESIGN.md §7.17, NAVEGACAO.md §4).
 *
 * Assistente acadêmico: chat curto com gerador local. A conversa vive
 * apenas na sessão PHP, sem tabela de histórico, e no máximo 6 mensagens da
 * usuária são aceitas. O botão "Gerar sugestões a partir da conversa" usa o
 * gerador local e leva para ia/revisar.php. A integração com IA real fica
 * para a Fase 6.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Conta apenas as mensagens enviadas pela usuária na conversa.
 */
function ia_chat_contar_turnos(array $mensagens): int
{
    $total = 0;

    foreach ($mensagens as $mensagem) {
        if (isset($mensagem['papel']) && $mensagem['papel'] === 'usuaria') {
            $total++;
        }
    }

    return $total;
}

/**
 * Guarda na sessão as sugestões montadas pelo assistente para a revisão.
 */
function ia_chat_salvar_sugestoes(int $trilha_id, array $sugestoes): void
{
    $lista = [];
    $numero = 1;

    foreach ($sugestoes as $sugestao) {
        if (!is_array($sugestao)) {
            continue;
        }

        $titulo = isset($sugestao['titulo']) ? trim((string) $sugestao['titulo']) : '';
        $descricao = isset($sugestao['descricao'])
            ? trim((string) $sugestao['descricao'])
            : '';

        if ($titulo === '') {
            continue;
        }

        $lista[] = [
            'id' => $numero,
            'titulo' => $titulo,
            'descricao' => $descricao,
        ];
        $numero++;
    }

    if (count($lista) > 0) {
        $_SESSION['ia_sugestoes'][$trilha_id] = $lista;
    }
}

$limite_turnos = 6;
$limite_caracteres = 500;

$trilha_id = filter_input(INPUT_GET, 'trilha', FILTER_VALIDATE_INT);
$trilha = null;
$erro_carregar = '';
$erro_geral = '';
$erro_mensagem = '';
$mensagem_digitada = '';
$mensagens = [];

if ($trilha_id === false || $trilha_id === null || $trilha_id <= 0) {
    http_response_code(404);
} else {
    try {
        $registro = Trilha::buscar_para_usuaria($trilha_id, (int) $_SESSION['user_id']);

        if ($registro === null || !empty($registro['is_template'])) {
            http_response_code(404);
        } else {
            $trilha = $registro;
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar trilha para o chat de IA: ' . $erro->getMessage());
        http_response_code(500);
        $erro_carregar = 'Não foi possível carregar a trilha. Tente novamente.';
    }
}

if ($trilha !== null) {
    if (!isset($_SESSION['ia_chat']) || !is_array($_SESSION['ia_chat'])) {
        $_SESSION['ia_chat'] = [];
    }

    if (!isset($_SESSION['ia_sugestoes']) || !is_array($_SESSION['ia_sugestoes'])) {
        $_SESSION['ia_sugestoes'] = [];
    }

    $metodo = isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : 'GET';

    if ($metodo !== 'POST') {
        if (isset($_GET['novo']) && (string) $_GET['novo'] === '1') {
            unset(
                $_SESSION['ia_chat'][$trilha_id],
                $_SESSION['ia_sugestoes'][$trilha_id]
            );

            header('Location: ' . url_base_projeto() . '/ia/chat.php?trilha=' . (int) $trilha_id);
            exit;
        }

        if (isset($_GET['sair']) && (string) $_GET['sair'] === '1') {
            unset(
                $_SESSION['ia_chat'][$trilha_id],
                $_SESSION['ia_sugestoes'][$trilha_id]
            );

            header('Location: ' . url_base_projeto() . '/trilhas/ver.php?id=' . (int) $trilha_id);
            exit;
        }
    }

    if (
        isset($_SESSION['ia_chat'][$trilha_id]) &&
        is_array($_SESSION['ia_chat'][$trilha_id])
    ) {
        foreach ($_SESSION['ia_chat'][$trilha_id] as $registro_mensagem) {
            if (!is_array($registro_mensagem)) {
                continue;
            }

            $papel = isset($registro_mensagem['papel']) &&
                $registro_mensagem['papel'] === 'usuaria'
                ? 'usuaria'
                : 'assistente';
            $texto_mensagem = isset($registro_mensagem['texto']) &&
                is_string($registro_mensagem['texto'])
                ? trim($registro_mensagem['texto'])
                : '';

            if ($texto_mensagem !== '') {
                $mensagens[] = [
                    'papel' => $papel,
                    'texto' => $texto_mensagem,
                ];
            }
        }
    }

    $area_trilha = isset($trilha['area_nome']) ? trim((string) $trilha['area_nome']) : '';
    $contexto = [
        'area' => $area_trilha,
        'nivel' => '',
    ];

    if ($metodo === 'POST') {
        $acao = isset($_POST['acao']) && is_string($_POST['acao'])
            ? $_POST['acao']
            : 'mensagem';

        if (!csrf_validar()) {
            $erro_geral = 'Sessão expirada. Tente novamente.';
        } elseif ($acao === 'encerrar') {
            unset(
                $_SESSION['ia_chat'][$trilha_id],
                $_SESSION['ia_sugestoes'][$trilha_id]
            );
            $_SESSION['flash'] = 'Conversa encerrada.';

            header('Location: ' . url_base_projeto() . '/trilhas/ver.php?id=' . (int) $trilha_id);
            exit;
        } elseif ($acao === 'gerar') {
            $textos_da_usuaria = [];

            foreach ($mensagens as $item) {
                if ($item['papel'] === 'usuaria') {
                    $textos_da_usuaria[] = $item['texto'];
                }
            }

            if (count($textos_da_usuaria) === 0) {
                $erro_geral = 'Envie ao menos uma mensagem antes de gerar sugestões.';
            } else {
                $sugestoes = [];
                $guardadas = isset($_SESSION['ia_sugestoes'][$trilha_id]) &&
                    is_array($_SESSION['ia_sugestoes'][$trilha_id])
                    ? $_SESSION['ia_sugestoes'][$trilha_id]
                    : [];

                if (count($guardadas) > 0) {
                    $sugestoes = $guardadas;
                } else {
                    $sugestoes = ia_gerar_sugestoes($textos_da_usuaria, $contexto);
                }

                $sugestoes_com_id = [];
                $numero = 1;

                foreach ($sugestoes as $sugestao) {
                    if (!is_array($sugestao)) {
                        continue;
                    }

                    $titulo = isset($sugestao['titulo'])
                        ? trim((string) $sugestao['titulo'])
                        : '';
                    $descricao = isset($sugestao['descricao'])
                        ? trim((string) $sugestao['descricao'])
                        : '';

                    if ($titulo === '') {
                        continue;
                    }

                    $sugestoes_com_id[] = [
                        'id' => $numero,
                        'titulo' => $titulo,
                        'descricao' => $descricao,
                    ];
                    $numero++;
                }

                if (count($sugestoes_com_id) === 0) {
                    $erro_geral = 'Não foi possível gerar sugestões. Tente novamente.';
                } else {
                    $_SESSION['ia_sugestoes'][$trilha_id] = $sugestoes_com_id;
                    unset($_SESSION['ia_chat'][$trilha_id]);

                    header('Location: ' . url_base_projeto() . '/ia/revisar.php?trilha=' . (int) $trilha_id);
                    exit;
                }
            }
        } else {
            $mensagem_digitada = isset($_POST['mensagem']) && is_string($_POST['mensagem'])
                ? trim($_POST['mensagem'])
                : '';
            $turnos_atuais = ia_chat_contar_turnos($mensagens);

            if ($mensagem_digitada === '') {
                $erro_mensagem = 'Escreva uma mensagem para continuar.';
            } elseif (mb_strlen($mensagem_digitada, 'UTF-8') > $limite_caracteres) {
                $erro_mensagem = 'A mensagem deve ter no máximo ' . $limite_caracteres . ' caracteres.';
            } elseif ($turnos_atuais >= $limite_turnos) {
                $erro_mensagem = 'Você atingiu o limite de ' . $limite_turnos . ' mensagens desta conversa.';
            } else {
                $contexto_conversa = $contexto;
                $contexto_conversa['mensagens'] = $mensagens;

                $resultado = ia_responder_conversa($mensagem_digitada, $contexto_conversa);

                $mensagens[] = [
                    'papel' => 'usuaria',
                    'texto' => $mensagem_digitada,
                ];
                $mensagens[] = [
                    'papel' => 'assistente',
                    'texto' => isset($resultado['resposta'])
                        ? (string) $resultado['resposta']
                        : '',
                ];

                $_SESSION['ia_chat'][$trilha_id] = $mensagens;

                if (
                    isset($resultado['sugestoes']) &&
                    is_array($resultado['sugestoes']) &&
                    count($resultado['sugestoes']) > 0
                ) {
                    ia_chat_salvar_sugestoes($trilha_id, $resultado['sugestoes']);
                }

                header('Location: ' . url_base_projeto() . '/ia/chat.php?trilha=' . (int) $trilha_id);
                exit;
            }
        }
    }
}

$turnos = ia_chat_contar_turnos($mensagens);
$area_exibida = $trilha !== null && isset($trilha['area_nome']) && trim((string) $trilha['area_nome']) !== ''
    ? trim((string) $trilha['area_nome'])
    : 'Sem área definida';
$textos_usuaria_exibicao = [];

foreach ($mensagens as $item_exibicao) {
    if ($item_exibicao['papel'] === 'usuaria') {
        $textos_usuaria_exibicao[] = $item_exibicao['texto'];
    }
}

$nivel_detectado = ia_detectar_nivel(implode(' ', $textos_usuaria_exibicao));
$nivel_exibido = ia_rotulo_nivel($nivel_detectado);
$nivel_exibido = $nivel_exibido !== '' ? $nivel_exibido : 'não informado';
$contexto_exibicao = $trilha !== null
    ? ['area' => isset($trilha['area_nome']) ? (string) $trilha['area_nome'] : '']
    : [];

$titulo_pagina = 'Assistente de estudos';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais da T13 — Assistente acadêmico (DESIGN.md §7.17). */
    .ia-chat {
        max-width: 720px;
    }

    .ia-chat__contexto {
        margin-bottom: var(--esp-4);
        padding: var(--esp-3) var(--esp-4);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-md);
        background: var(--cor-destaque-suave);
        color: var(--cor-texto);
        font-size: 0.9375rem;
        line-height: 1.5;
    }

    .ia-chat__badge {
        display: flex;
        flex-direction: column;
        gap: var(--esp-1);
        margin: 0 0 var(--esp-4);
        padding: var(--esp-2) var(--esp-3);
        border-left: 4px solid var(--cor-ceu);
        border-radius: var(--raio-md);
        background: var(--cor-ceu-clara);
        color: var(--cor-texto);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .ia-chat__badge-titulo {
        font-size: 0.9375rem;
        font-weight: 700;
    }

    .ia-chat__janela {
        margin-bottom: var(--esp-4);
    }

    .ia-chat__mensagens {
        display: flex;
        flex-direction: column;
        gap: var(--esp-3);
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ia-chat__mensagem {
        width: fit-content;
        max-width: 70%;
        padding: var(--esp-3) var(--esp-4);
        border: 1px solid var(--cor-borda);
        border-radius: var(--raio-md);
        font-size: 0.9375rem;
        line-height: 1.5;
    }

    .ia-chat__mensagem--assistente {
        align-self: flex-start;
        border: 1px solid var(--cor-borda-forte);
        background: var(--cor-superficie);
    }

    .ia-chat__mensagem--usuaria {
        align-self: flex-end;
        border-color: var(--cor-rosa);
        background: var(--cor-destaque-clara);
    }

    .ia-chat__autor {
        display: block;
        margin-bottom: var(--esp-1);
        color: var(--cor-texto-suave);
        font-size: 0.8125rem;
        font-weight: 700;
    }

    .ia-chat__texto {
        margin: 0;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .ia-chat__contador {
        margin-bottom: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        font-variant-numeric: tabular-nums;
        line-height: 1.5;
    }

    .ia-chat__chips {
        display: flex;
        flex-wrap: wrap;
        gap: var(--esp-2);
        margin: var(--esp-1) 0 0;
    }

    .ia-chat__chips-legenda {
        flex-basis: 100%;
        margin-bottom: var(--esp-1);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        font-weight: 600;
    }

    .ia-chat__chip {
        min-height: 44px;
        padding: var(--esp-2) var(--esp-3);
        border: 1px solid var(--cor-borda-forte);
        border-radius: 999px;
        background: var(--cor-superficie);
        color: var(--cor-texto);
        font: inherit;
        font-size: 0.875rem;
        cursor: pointer;
    }

    .ia-chat__chip:hover {
        border-color: var(--cor-destaque);
        background: var(--cor-destaque-suave);
        color: var(--cor-destaque-escura);
    }

    .ia-chat__chip:focus-visible {
        outline: 2px solid var(--cor-destaque);
        outline-offset: 2px;
    }

    .ia-chat__pensando {
        margin: var(--esp-2) 0 0;
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        font-style: italic;
    }

    .ia-chat__pensando[hidden] {
        display: none;
    }

    .ia-chat__acoes {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-5);
    }

    .ia-chat__acoes form {
        margin: 0;
    }

    .ia-chat__acoes .btn {
        width: 100%;
    }

    .ia-chat__erro {
        margin-top: var(--esp-1);
    }

    @media (min-width: 640px) {
        .ia-form__acoes .btn--primario {
            width: auto;
        }

        .ia-chat__acoes {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
        }

        .ia-chat__acoes .btn {
            width: auto;
        }
    }
</style>

<div class="container">
    <a class="voltar" href="<?php echo e($trilha !== null ? $url('ia/chat.php?trilha=' . (int) $trilha['id'] . '&sair=1') : $url('trilhas/index.php')); ?>">← Voltar para a trilha</a>

    <?php if ($erro_carregar !== ''): ?>
        <section class="ia-form" aria-labelledby="titulo-chat-erro">
            <h1 id="titulo-chat-erro">Assistente de estudos</h1>
            <div class="alerta alerta--erro" role="alert">
                <?php echo e($erro_carregar); ?>
            </div>
        </section>
    <?php elseif ($trilha === null): ?>
        <section class="ia-form" aria-labelledby="titulo-trilha-nao-encontrada">
            <h1 id="titulo-trilha-nao-encontrada">Trilha não encontrada</h1>
            <p>Esta trilha não existe ou você não tem acesso a ela.</p>
            <p><a class="btn btn--secundario" href="<?php echo e($url('trilhas/index.php')); ?>">Voltar para trilhas</a></p>
        </section>
    <?php else: ?>
        <section class="ia-form ia-chat" aria-labelledby="titulo-ia">
            <header class="ia-form__cabecalho">
                <span class="ia-form__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M12 2.5l1.9 6.1 6.1 1.9-6.1 1.9L12 18.5l-1.9-6.1L4 10.5l6.1-1.9L12 2.5z"></path>
                        <path fill="currentColor" d="M19 15l.9 2.6 2.6.9-2.6.9L19 22l-.9-2.6-2.6-.9 2.6-.9L19 15z"></path>
                    </svg>
                </span>
                <div>
                    <h1 id="titulo-ia">Assistente de estudos</h1>
                    <p class="ia-form__subtitulo">Converse em poucas mensagens para receber ideias de atividades.</p>
                </div>
            </header>

            <div class="ia-chat__badge" role="note">
                <strong class="ia-chat__badge-titulo">Assistente acadêmico</strong>
                <span>Respostas geradas localmente para fins de estudo.</span>
            </div>

            <div class="alerta alerta--info ia-form__privacidade" role="note">
                <span aria-hidden="true">i</span>
                <p>
                    Não envie seu nome, e-mail ou outros dados pessoais.
                    Compartilhe apenas a área, o nível e o objetivo de estudo.
                </p>
            </div>

            <p class="ia-chat__contexto">
                Trilha: <strong><?php echo e((string) $trilha['titulo']); ?></strong>
                · Área: <?php echo e($area_exibida); ?>
                · Nível: <?php echo e($nivel_exibido); ?>
            </p>

            <div class="ia-chat__janela">
                <ol class="ia-chat__mensagens" id="ia-chat-mensagens" role="log" aria-live="polite" aria-label="Conversa com o assistente">
                    <li class="ia-chat__mensagem ia-chat__mensagem--assistente">
                        <span class="ia-chat__autor">Assistente</span>
                        <p class="ia-chat__texto"><?php echo e(ia_mensagem_inicial($contexto_exibicao)); ?></p>
                    </li>

                    <?php foreach ($mensagens as $item): ?>
                        <?php $e_usuaria = $item['papel'] === 'usuaria'; ?>
                        <li class="ia-chat__mensagem <?php echo $e_usuaria ? 'ia-chat__mensagem--usuaria' : 'ia-chat__mensagem--assistente'; ?>">
                            <span class="ia-chat__autor"><?php echo $e_usuaria ? 'Você' : 'Assistente'; ?></span>
                            <p class="ia-chat__texto"><?php echo e($item['texto']); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <p class="ia-chat__contador" role="status" aria-live="polite">
                Você já enviou <strong><?php echo (int) $turnos; ?> de <?php echo (int) $limite_turnos; ?></strong> mensagens nesta conversa.
            </p>

            <?php if ($erro_geral !== ''): ?>
                <div class="alerta alerta--erro" role="alert">
                    <?php echo e($erro_geral); ?>
                </div>
            <?php endif; ?>

            <?php if ($turnos >= $limite_turnos): ?>
                <div class="alerta alerta--aviso" role="status">
                    <span aria-hidden="true">!</span>
                    <p>
                        Limite de <?php echo (int) $limite_turnos; ?> mensagens atingido.
                        Gere as sugestões a partir da conversa ou limpe a conversa para começar outra.
                    </p>
                </div>
            <?php else: ?>
                <form
                    class="ia-form__form"
                    id="ia-chat-form"
                    action="<?php echo e($url('ia/chat.php?trilha=' . (int) $trilha['id'])); ?>"
                    method="post"
                >
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="acao" value="mensagem">

                    <div class="campo<?php echo $erro_mensagem !== '' ? ' campo--erro' : ''; ?>">
                        <label class="campo__rotulo" for="mensagem">Sua mensagem *</label>
                        <textarea
                            class="campo__controle campo__controle--textarea"
                            id="mensagem"
                            name="mensagem"
                            rows="3"
                            maxlength="<?php echo (int) $limite_caracteres; ?>"
                            placeholder="Ex.: quero começar em front-end, o que praticar primeiro?"
                            aria-describedby="mensagem-ajuda mensagem-erro"
                            required
                            <?php echo $erro_mensagem !== '' ? 'aria-invalid="true"' : ''; ?>
                        ><?php echo e($mensagem_digitada); ?></textarea>
                        <p class="campo__apoio" id="mensagem-ajuda">Até <?php echo (int) $limite_caracteres; ?> caracteres. Não inclua dados pessoais.</p>
                        <p class="campo__erro ia-chat__erro" id="mensagem-erro" role="alert"><?php echo e($erro_mensagem); ?></p>
                    </div>

                    <div class="ia-chat__chips" role="group" aria-labelledby="ia-chat-chips-legenda">
                        <span class="ia-chat__chips-legenda" id="ia-chat-chips-legenda">Sugestões rápidas</span>
                        <?php foreach (['Frontend', 'Dados', 'Design', 'Por onde começar', 'Quero praticar'] as $chip): ?>
                            <button class="ia-chat__chip" type="button" data-mensagem="<?php echo e($chip); ?>"><?php echo e($chip); ?></button>
                        <?php endforeach; ?>
                    </div>

                    <div class="ia-form__acoes">
                        <button class="btn btn--primario" type="submit" id="ia-chat-enviar">Enviar mensagem</button>
                    </div>
                    <p class="ia-chat__pensando" id="ia-chat-pensando" role="status" aria-live="polite" hidden>Assistente está pensando...</p>
                </form>
            <?php endif; ?>

            <div class="ia-chat__acoes">
                <form action="<?php echo e($url('ia/chat.php?trilha=' . (int) $trilha['id'])); ?>" method="post">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="acao" value="gerar">
                    <button class="btn btn--primario" type="submit">Gerar sugestões a partir da conversa</button>
                </form>

                <a class="btn btn--discreto" href="<?php echo e($url('ia/chat.php?trilha=' . (int) $trilha['id'] . '&novo=1')); ?>">Limpar conversa</a>
            </div>
        </section>
    <?php endif; ?>
</div>

<script>
    (function () {
        'use strict';

        const janela = document.getElementById('ia-chat-mensagens');
        const campo = document.getElementById('mensagem');
        const formulario = document.getElementById('ia-chat-form');
        const pensando = document.getElementById('ia-chat-pensando');
        const enviar = document.getElementById('ia-chat-enviar');
        const chips = document.querySelectorAll('.ia-chat__chip');

        if (janela && janela.lastElementChild !== null) {
            janela.lastElementChild.scrollIntoView({ block: 'nearest' });
        }

        if (campo) {
            campo.focus({ preventScroll: true });
        }

        if (formulario && campo) {
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    campo.value = chip.getAttribute('data-mensagem') || '';

                    if (typeof formulario.requestSubmit === 'function') {
                        formulario.requestSubmit();
                    } else {
                        formulario.submit();
                    }
                });
            });

            formulario.addEventListener('submit', function () {
                if (pensando) {
                    pensando.hidden = false;
                }

                window.setTimeout(function () {
                    if (enviar) {
                        enviar.disabled = true;
                        enviar.textContent = 'Enviando...';
                    }
                }, 0);
            });
        }

        window.addEventListener('pageshow', function () {
            if (enviar) {
                enviar.disabled = false;
                enviar.textContent = 'Enviar mensagem';
            }

            if (pensando) {
                pensando.hidden = true;
            }
        });
    })();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
