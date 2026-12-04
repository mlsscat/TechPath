<?php
declare(strict_types=1);

/*
 * T13 — Sugestões com IA (DESIGN.md §7.17/§7.18, NAVEGACAO.md §4).
 *
 * Tela visual com dados de exemplo fixos. A chamada real ao provedor de IA
 * entra na Fase 6 do PLANO.md; aqui validamos o formulário, o aviso de
 * privacidade, o contador de caracteres e o estado de carregamento com
 * esqueleto. Nenhum dado é enviado nem gravado.
 */

if (!function_exists('e')) {
    function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}

$areas = [
    'frontend' => 'Frontend',
    'dados' => 'Dados',
    'ux-ui' => 'UX/UI Design',
    'backend' => 'Backend',
    'seguranca' => 'Segurança',
    'mobile' => 'Mobile',
];

$trilha_id = 1;
$area_padrao = 'frontend';
$nivel_padrao = 'intermediario';

$titulo_pagina = 'Sugestões com IA';
$pagina_ativa = 'trilhas';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <a class="voltar" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">← Voltar para a trilha</a>

    <section class="ia-form" aria-labelledby="titulo-ia">
        <header class="ia-form__cabecalho">
            <span class="ia-form__icone" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M12 2.5l1.9 6.1 6.1 1.9-6.1 1.9L12 18.5l-1.9-6.1L4 10.5l6.1-1.9L12 2.5z"></path>
                    <path fill="currentColor" d="M19 15l.9 2.6 2.6.9-2.6.9L19 22l-.9-2.6-2.6-.9 2.6-.9L19 15z"></path>
                </svg>
            </span>
            <div>
                <h1 id="titulo-ia">Sugestões com IA</h1>
                <p class="ia-form__subtitulo">Conte o que você quer aprender — a IA propõe o caminho.</p>
            </div>
        </header>

        <div class="alerta alerta--info ia-form__privacidade" role="note">
            <span aria-hidden="true">i</span>
            <p>
                Enviaremos apenas a área, o nível e o objetivo.
                <strong>Não enviamos seu nome nem seu e-mail.</strong>
            </p>
        </div>

        <form
            class="ia-form__form"
            id="form-ia"
            action="<?php echo e($url('ia/solicitar.php?trilha=' . (int) $trilha_id)); ?>"
            method="post"
        >
            <div class="campo">
                <label class="campo__rotulo" for="area">Área de interesse *</label>
                <select class="campo__controle" id="area" name="area" required>
                    <option value="">Escolha uma área</option>
                    <?php foreach ($areas as $valor => $rotulo): ?>
                        <option
                            value="<?php echo e($valor); ?>"
                            <?php echo $valor === $area_padrao ? 'selected' : ''; ?>
                        ><?php echo e($rotulo); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <fieldset class="campo campo-radio">
                <legend class="campo__rotulo">Nível *</legend>
                <div class="campo-radio__grupo">
                    <label class="campo-radio__opcao" for="nivel-iniciante">
                        <input
                            type="radio"
                            id="nivel-iniciante"
                            name="nivel"
                            value="iniciante"
                            <?php echo $nivel_padrao === 'iniciante' ? 'checked' : ''; ?>
                            required
                        >
                        <span>Iniciante</span>
                    </label>

                    <label class="campo-radio__opcao" for="nivel-intermediario">
                        <input
                            type="radio"
                            id="nivel-intermediario"
                            name="nivel"
                            value="intermediario"
                            <?php echo $nivel_padrao === 'intermediario' ? 'checked' : ''; ?>
                        >
                        <span>Intermediário</span>
                    </label>

                    <label class="campo-radio__opcao" for="nivel-avancado">
                        <input
                            type="radio"
                            id="nivel-avancado"
                            name="nivel"
                            value="avancado"
                            <?php echo $nivel_padrao === 'avancado' ? 'checked' : ''; ?>
                        >
                        <span>Avançado</span>
                    </label>
                </div>
            </fieldset>

            <div class="campo">
                <label class="campo__rotulo" for="objetivo">Objetivo *</label>
                <textarea
                    class="campo__controle campo__controle--textarea"
                    id="objetivo"
                    name="objetivo"
                    rows="4"
                    minlength="10"
                    maxlength="300"
                    placeholder="Ex.: quero criar minha primeira página e entender o básico de CSS."
                    aria-describedby="objetivo-apoio objetivo-contador"
                    required
                ></textarea>
                <p class="campo__apoio" id="objetivo-apoio">Entre 10 e 300 caracteres.</p>
                <p class="campo__contador" id="objetivo-contador" aria-live="polite">0/300 caracteres</p>
            </div>

            <div class="ia-form__acoes">
                <button class="btn btn--primario" type="submit" id="botao-gerar">Gerar sugestões</button>
                <a class="btn btn--discreto" href="<?php echo e($url('trilhas/ver.php?id=' . (int) $trilha_id)); ?>">Cancelar</a>
            </div>
        </form>

        <div class="ia-carregando oculto" id="ia-carregando" hidden>
            <p class="ia-carregando__aviso" role="status">
                <span class="visualmente-oculto">Carregando sugestões.</span>
                Desenhando sugestões para você… Isso pode levar alguns segundos.
            </p>

            <div class="ia-carregando__lista" aria-hidden="true">
                <div class="esqueleto-ia">
                    <span class="esqueleto-ia__caixa"></span>
                    <span class="esqueleto-ia__linhas">
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--titulo"></span>
                        <span class="esqueleto-ia__linha"></span>
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--curta"></span>
                    </span>
                </div>

                <div class="esqueleto-ia">
                    <span class="esqueleto-ia__caixa"></span>
                    <span class="esqueleto-ia__linhas">
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--titulo"></span>
                        <span class="esqueleto-ia__linha"></span>
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--curta"></span>
                    </span>
                </div>

                <div class="esqueleto-ia">
                    <span class="esqueleto-ia__caixa"></span>
                    <span class="esqueleto-ia__linhas">
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--titulo"></span>
                        <span class="esqueleto-ia__linha"></span>
                        <span class="esqueleto-ia__linha esqueleto-ia__linha--curta"></span>
                    </span>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    (function () {
        var formulario = document.getElementById('form-ia');
        var botao = document.getElementById('botao-gerar');
        var carregando = document.getElementById('ia-carregando');
        var objetivo = document.getElementById('objetivo');
        var contador = document.getElementById('objetivo-contador');

        if (!formulario || !botao || !carregando || !objetivo || !contador) {
            return;
        }

        function atualizarContador() {
            contador.textContent = objetivo.value.length + '/300 caracteres';
        }

        objetivo.addEventListener('input', atualizarContador);
        atualizarContador();

        formulario.addEventListener('submit', function (evento) {
            evento.preventDefault();

            botao.textContent = 'Gerando sugestões…';
            botao.disabled = true;
            botao.setAttribute('aria-busy', 'true');
            formulario.setAttribute('aria-busy', 'true');

            carregando.classList.remove('oculto');
            carregando.hidden = false;
        });
    })();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
