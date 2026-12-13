<?php
declare(strict_types=1);

require __DIR__ . '/../includes/auth.php';
exigir_login();

require __DIR__ . '/../includes/db.php';

/*
 * T11 — Criar atividade (DESIGN.md §7.1/§7.2, NAVEGACAO.md §4).
 *
 * Só a dona pode adicionar atividades à própria trilha (trilhas modelo são
 * personalizadas em outra tela). Processa o POST, valida os campos, calcula
 * a próxima ordem e insere a atividade como pendente. Em caso de erro,
 * repopula o formulário; em sucesso, volta ao detalhe com flash.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$trail_id = filter_input(INPUT_GET, 'trail_id', FILTER_VALIDATE_INT);
$trilha = null;
$erros = [];
$erro_carregar = '';

$titulo_atividade = '';
$link_material = '';

if ($trail_id === false || $trail_id === null || $trail_id <= 0) {
    http_response_code(404);
} else {
    try {
        $consulta = $pdo->prepare(
            'SELECT id, titulo FROM trails ' .
            'WHERE id = :id AND user_id = :user_id AND is_template = 0 ' .
            'LIMIT 1'
        );
        $consulta->execute([
            'id' => $trail_id,
            'user_id' => (int) $_SESSION['user_id'],
        ]);
        $registro = $consulta->fetch();

        if ($registro === false) {
            http_response_code(404);
        } else {
            $trilha = $registro;
        }
    } catch (PDOException $erro) {
        error_log('Falha ao carregar trilha para nova atividade: ' . $erro->getMessage());
        http_response_code(500);
        $erro_carregar = 'Não foi possível carregar a trilha. Tente novamente.';
    }
}

if (
    $erro_carregar === ''
    && $trilha !== null
    && isset($_SERVER['REQUEST_METHOD'])
    && $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $titulo_atividade = isset($_POST['titulo'])
        ? trim((string) $_POST['titulo'])
        : '';

    if (isset($_POST['link_material'])) {
        $link_material = trim((string) $_POST['link_material']);
    } elseif (isset($_POST['link'])) {
        $link_material = trim((string) $_POST['link']);
    } else {
        $link_material = '';
    }

    if (!csrf_validar()) {
        $erros['csrf'] = 'Sessão expirada. Tente novamente.';
    } else {
        if ($titulo_atividade === '') {
            $erros['titulo'] = 'Informe o título da atividade.';
        } elseif (
            mb_strlen($titulo_atividade, 'UTF-8') < 3 ||
            mb_strlen($titulo_atividade, 'UTF-8') > 120
        ) {
            $erros['titulo'] = 'O título precisa ter entre 3 e 120 caracteres.';
        }

        if ($link_material !== '') {
            $link_valido = filter_var($link_material, FILTER_VALIDATE_URL);
            $esquema = strtolower((string) parse_url($link_material, PHP_URL_SCHEME));

            if ($link_valido === false || ($esquema !== 'http' && $esquema !== 'https')) {
                $erros['link'] = 'Informe um link começando com http:// ou https://';
            }
        }

        if (count($erros) === 0) {
            try {
                $consulta = $pdo->prepare(
                    'SELECT COALESCE(MAX(ordem), 0) + 1 FROM activities ' .
                    'WHERE trail_id = :trail_id'
                );
                $consulta->execute(['trail_id' => $trail_id]);
                $ordem = (int) $consulta->fetchColumn();

                $inserir = $pdo->prepare(
                    'INSERT INTO activities (trail_id, titulo, link, status, ' .
                    'ordem, origem_ia) VALUES (:trail_id, :titulo, :link, ' .
                    "'pendente', :ordem, 0)"
                );
                $inserir->execute([
                    'trail_id' => $trail_id,
                    'titulo' => $titulo_atividade,
                    'link' => $link_material === '' ? null : $link_material,
                    'ordem' => $ordem,
                ]);

                $_SESSION['flash'] = 'Atividade adicionada!';

                header(
                    'Location: ' . url_base_projeto() .
                    '/trilhas/ver.php?id=' . (int) $trail_id
                );
                exit;
            } catch (PDOException $erro) {
                error_log('Falha ao criar atividade: ' . $erro->getMessage());
                $erros['geral'] = 'Não foi possível adicionar a atividade. Tente novamente.';
            }
        }
    }
}

$titulo_pagina = 'Adicionar atividade';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<style>
    /* Estilos locais desta tela, conforme DESIGN.md §7.1/§7.2. */
    .voltar {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: var(--esp-2);
        color: var(--cor-texto-suave);
        font-weight: 600;
    }

    .voltar:hover {
        color: var(--cor-primaria);
    }

    .formulario {
        max-width: 640px;
    }

    .formulario__obrigatorio {
        margin-top: var(--esp-2);
        color: var(--cor-texto-suave);
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .formulario__form {
        display: flex;
        flex-direction: column;
        gap: var(--esp-4);
        margin-top: var(--esp-5);
    }

    .formulario__acoes {
        display: flex;
        flex-direction: column;
        gap: var(--esp-2);
        margin-top: var(--esp-2);
    }

    .formulario__botao {
        width: 100%;
    }

    /* Reserva a linha da mensagem de erro do link sem deslocar o formulário. */
    .campo__erro:empty {
        min-height: 1.3125rem;
    }

    @media (min-width: 640px) {
        .formulario__acoes {
            flex-direction: row;
            align-items: center;
        }

        .formulario__botao {
            width: auto;
        }
    }
</style>

<div class="container">
    <div class="formulario">
        <a class="voltar" href="<?php echo e($trilha !== null ? $url('trilhas/ver.php?id=' . (int) $trilha['id']) : $url('trilhas/index.php')); ?>">← Voltar para a trilha</a>

        <?php if ($erro_carregar !== ''): ?>
            <h1>Adicionar atividade</h1>
            <div class="alerta alerta--erro" role="alert">
                <?php echo e($erro_carregar); ?>
            </div>
        <?php elseif ($trilha === null): ?>
            <h1>Trilha não encontrada</h1>
            <p>Esta trilha não existe ou você não tem permissão para adicionar atividades.</p>
            <p><a class="btn btn--secundario" href="<?php echo e($url('trilhas/index.php')); ?>">Voltar para trilhas</a></p>
        <?php else: ?>
            <h1>Adicionar atividade em <?php echo e($trilha['titulo']); ?></h1>
            <p class="formulario__obrigatorio">* obrigatório</p>

            <form
                class="formulario__form needs-validation"
                action="<?php echo e($url('atividades/criar.php?trail_id=' . (int) $trilha['id'])); ?>"
                method="post"
                novalidate
            >
                <?php echo csrf_campo(); ?>

                <?php if (count($erros) > 0): ?>
                    <div class="alerta alerta--erro" role="alert">
                        <div>
                            <p><strong>Não foi possível adicionar a atividade:</strong></p>
                            <ul class="resumo-erros__lista">
                                <?php foreach ($erros as $erro): ?>
                                    <li><?php echo e($erro); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="campo<?php echo isset($erros['titulo']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="titulo">Título *</label>
                    <input
                        class="campo__controle"
                        id="titulo"
                        name="titulo"
                        type="text"
                        minlength="3"
                        maxlength="120"
                        value="<?php echo e($titulo_atividade); ?>"
                        placeholder="Ex.: Explorar o DOM"
                        aria-describedby="titulo-apoio titulo-erro"
                        required
                        <?php echo isset($erros['titulo']) ? 'aria-invalid="true"' : ''; ?>
                    >
                    <p class="campo__apoio" id="titulo-apoio">Entre 3 e 120 caracteres.</p>
                    <span class="error-message" id="titulo-erro"><?php echo e(isset($erros['titulo']) ? $erros['titulo'] : 'O título precisa ter entre 3 e 120 caracteres.'); ?></span>
                </div>

                <div class="campo<?php echo isset($erros['link']) ? ' campo--erro' : ''; ?>">
                    <label class="campo__rotulo" for="link_material">Link do material</label>
                    <input
                        class="campo__controle"
                        id="link_material"
                        name="link_material"
                        type="url"
                        pattern="https?://.+"
                        value="<?php echo e($link_material); ?>"
                        placeholder="https://"
                        aria-describedby="link-ajuda link-erro"
                        <?php echo isset($erros['link']) ? 'aria-invalid="true"' : ''; ?>
                    >
                    <p class="campo__apoio" id="link-ajuda">Opcional. Comece com http:// ou https://.</p>
                    <span class="error-message" id="link-erro"><?php echo e(isset($erros['link']) ? $erros['link'] : 'Informe um link começando com http:// ou https://'); ?></span>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn--primario formulario__botao" type="submit">Adicionar atividade</button>
                    <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha['id'])); ?>">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
