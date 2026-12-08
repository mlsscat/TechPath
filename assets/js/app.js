'use strict';

/*
 * JavaScript base do TechPath.
 *
 * Os contadores apenas refletem o estado do formulário no navegador; a
 * validação de verdade continua sendo repetida no PHP. Nenhum programa é
 * iniciado aqui: cada função ignora a página em que não encontra seus
 * elementos.
 */

(function () {
    var LIMITE_OBJETIVO = 300;
    var MINIMO_OBJETIVO = 10;

    /*
     * ia/solicitar.php — contador de caracteres do objetivo e bloqueio do
     * envio fora da faixa de 10 a 300 caracteres.
     */
    function initContadorIA() {
        var objetivo = document.getElementById('objetivo');
        var contador = document.getElementById('objetivo-contador');
        var botao = document.getElementById('botao-gerar');

        if (!objetivo || !contador || !botao) {
            return;
        }

        var formulario = document.getElementById('form-ia');
        var carregando = document.getElementById('ia-carregando');

        if (!contador.hasAttribute('aria-live')) {
            contador.setAttribute('aria-live', 'polite');
        }

        function quantidadeValida(quantidade) {
            return quantidade >= MINIMO_OBJETIVO && quantidade <= LIMITE_OBJETIVO;
        }

        function atualizarContador() {
            var quantidade = objetivo.value.length;
            var valido = quantidadeValida(quantidade);
            var desabilitado = !valido;

            contador.textContent = quantidade + '/' + LIMITE_OBJETIVO + ' caracteres';
            botao.disabled = desabilitado;
            botao.setAttribute('aria-disabled', desabilitado ? 'true' : 'false');
        }

        objetivo.addEventListener('input', atualizarContador);
        atualizarContador();

        /*
         * Mantém o estado de carregamento da tela visual T13 (esqueleto),
         * que antes vivia em um <script> inline.
         */
        if (formulario && carregando) {
            formulario.addEventListener('submit', function (evento) {
                evento.preventDefault();

                botao.textContent = 'Gerando sugestões…';
                botao.disabled = true;
                botao.setAttribute('aria-disabled', 'true');
                botao.setAttribute('aria-busy', 'true');
                formulario.setAttribute('aria-busy', 'true');

                carregando.classList.remove('oculto');
                carregando.hidden = false;
            });
        }
    }

    /*
     * ia/revisar.php — conta as sugestões marcadas e desabilita o botão
     * quando nenhuma está selecionada.
     */
    function initContadorSugestoes() {
        var lista = document.getElementById('lista-sugestoes');
        var contagem = document.getElementById('sugestoes-contagem');
        var selecionadas = document.getElementById('sugestoes-selecionadas');
        var total = document.getElementById('sugestoes-total');
        var botaoAdicionar = document.getElementById('adicionar-selecionadas');

        if (!lista || !selecionadas || !total || !botaoAdicionar) {
            return;
        }

        var caixas = lista.querySelectorAll('.sugestao input[type="checkbox"]');

        if (!caixas.length) {
            return;
        }

        if (contagem && !contagem.hasAttribute('aria-live')) {
            contagem.setAttribute('aria-live', 'polite');
        }

        total.textContent = String(caixas.length);

        function atualizar() {
            var quantidade = 0;
            var i;
            var item;

            for (i = 0; i < caixas.length; i++) {
                item = caixas[i].closest('.sugestao');

                if (caixas[i].checked) {
                    quantidade++;
                    if (item) {
                        item.classList.add('sugestao--selecionada');
                    }
                } else if (item) {
                    item.classList.remove('sugestao--selecionada');
                }
            }

            selecionadas.textContent = String(quantidade);
            botaoAdicionar.disabled = quantidade === 0;
            botaoAdicionar.setAttribute('aria-disabled', quantidade === 0 ? 'true' : 'false');
        }

        var i;

        for (i = 0; i < caixas.length; i++) {
            caixas[i].addEventListener('change', atualizar);
        }

        atualizar();

        // DESIGN.md §9.1: foco no primeiro checkbox ao chegar em T14.
        caixas[0].focus();
    }

    /*
     * ia/revisar.php — alterna entre marcar e desmarcar todas as sugestões.
     *
     * Cada checkbox recebe um evento 'change' para o contador
     * (initContadorSugestoes) recalcular a contagem e o botão primário.
     */
    function initSelecionarTodas() {
        var botao = document.getElementById('selecionar-todas');
        var lista = document.getElementById('lista-sugestoes');

        if (!botao || !lista) {
            return;
        }

        var caixas = lista.querySelectorAll('.sugestao input[type="checkbox"]');

        if (!caixas.length) {
            return;
        }

        function todasMarcadas() {
            var i;

            for (i = 0; i < caixas.length; i++) {
                if (!caixas[i].checked) {
                    return false;
                }
            }

            return true;
        }

        function atualizarTexto() {
            botao.textContent = todasMarcadas() ? 'Desmarcar todas' : 'Selecionar todas';
        }

        var i;

        botao.addEventListener('click', function () {
            var marcar = !todasMarcadas();
            var j;

            for (j = 0; j < caixas.length; j++) {
                caixas[j].checked = marcar;
                caixas[j].dispatchEvent(new Event('change', { bubbles: true }));
            }

            atualizarTexto();
        });

        for (i = 0; i < caixas.length; i++) {
            caixas[i].addEventListener('change', atualizarTexto);
        }

        atualizarTexto();
    }

    /*
     * trilhas/index.php — confirmação visual da exclusão.
     *
     * O <dialog> nativo prende o foco, fecha com Esc e devolve o foco ao
     * gatilho. Aqui só preenchemos o nome da trilha, abrimos e fechamos.
     * Nada é enviado: o POST e o token CSRF entram na Fase 3.
     */
    function initConfirmacaoExclusao() {
        var dialogo = document.getElementById('dialogo-excluir');
        var nome = document.getElementById('nome-trilha-excluir');
        var gatilhos = document.querySelectorAll('[data-excluir-trilha]');

        if (!dialogo || !nome || !gatilhos.length || typeof dialogo.showModal !== 'function') {
            return;
        }

        var botaoCancelar = dialogo.querySelector('[data-fechar-dialogo]');
        var botaoConfirmar = dialogo.querySelector('[data-confirmar-exclusao]');
        var formulario = dialogo.querySelector('[data-form-excluir]');
        var i;

        function abrir(evento) {
            nome.textContent = evento.currentTarget.getAttribute('data-trilha-nome') || '';

            if (!dialogo.open) {
                dialogo.showModal();
            }

            if (botaoCancelar) {
                botaoCancelar.focus();
            }
        }

        function fechar() {
            dialogo.close();
        }

        for (i = 0; i < gatilhos.length; i++) {
            gatilhos[i].addEventListener('click', abrir);
        }

        if (botaoCancelar) {
            botaoCancelar.addEventListener('click', fechar);
        }

        if (botaoConfirmar) {
            botaoConfirmar.addEventListener('click', fechar);
        }

        if (formulario) {
            formulario.addEventListener('submit', function (evento) {
                evento.preventDefault();
                fechar();
            });
        }

        dialogo.addEventListener('click', function (evento) {
            if (evento.target === dialogo) {
                fechar();
            }
        });
    }

    /*
     * Formulários .needs-validation — validação controlada por JS.
     *
     * Os formulários usam novalidate. O PHP também valida no servidor; aqui
     * controlamos as classes .campo--erro/.campo--ok. Login e cadastro ainda
     * não têm processo no servidor e ficam sempre bloqueados; as demais
     * telas só são bloqueadas quando há campo inválido.
     *
     * Até o primeiro submit nenhuma mensagem aparece. Depois disso, o estado
     * de cada campo é atualizado enquanto a usuária digita.
     */
    function initValidacaoFlyonUI() {
        var formularios = document.querySelectorAll('form.needs-validation');
        var i;

        function marcarErro(pai) {
            pai.classList.remove('campo--ok');
            pai.classList.add('campo--erro');
        }

        function marcarOk(pai) {
            pai.classList.remove('campo--erro');
            pai.classList.add('campo--ok');
        }

        /*
         * minlength/maxlength não entram em checkValidity() para valores
         * preenchidos por script ou vindos do servidor. Conferimos o tamanho
         * explicitamente para a mensagem aparecer também nesses casos.
         */
        function campoValido(campo) {
            var valor = campo.value;

            if (campo.maxLength >= 0 && valor.length > campo.maxLength) {
                return false;
            }

            if (campo.minLength > 0 && valor !== '' && valor.length < campo.minLength) {
                return false;
            }

            return campo.checkValidity();
        }

        for (i = 0; i < formularios.length; i++) {
            (function (formulario) {
                var senha = formulario.querySelector('#senha');
                var confirmar = formulario.querySelector('#confirmar-senha');
                var campos = formulario.querySelectorAll('input, select, textarea');
                var acao = formulario.getAttribute('action') || '';
                var bloquearEnvio = /(^|\/)(login|cadastro)\.php(\?|$)/i.test(acao);
                var j;

                function atualizarConfirmacao() {
                    if (!senha || !confirmar) {
                        return;
                    }

                    if (confirmar.value === '' || confirmar.value === senha.value) {
                        confirmar.setCustomValidity('');
                    } else {
                        confirmar.setCustomValidity('As senhas não coincidem.');
                    }
                }

                for (j = 0; j < campos.length; j++) {
                    (function (campo) {
                        var pai = campo.closest('.campo');

                        if (!pai) {
                            return;
                        }

                        campo.addEventListener('input', function () {
                            var jaValidado = pai.classList.contains('campo--erro') ||
                                pai.classList.contains('campo--ok');

                            if (!jaValidado) {
                                return;
                            }

                            if (campoValido(campo)) {
                                marcarOk(pai);
                            } else {
                                marcarErro(pai);
                            }
                        });
                    })(campos[j]);
                }

                formulario.addEventListener('submit', function (evento) {
                    var primeiroInvalido = null;
                    var invalido = false;
                    var k;
                    var campo;
                    var pai;

                    atualizarConfirmacao();

                    for (k = 0; k < campos.length; k++) {
                        campo = campos[k];
                        pai = campo.closest('.campo');

                        if (!pai) {
                            continue;
                        }

                        if (campoValido(campo)) {
                            marcarOk(pai);
                        } else {
                            invalido = true;
                            marcarErro(pai);

                            if (primeiroInvalido === null) {
                                primeiroInvalido = campo;
                            }
                        }
                    }

                    // Login e cadastro ainda não têm processo no servidor.
                    if (invalido || bloquearEnvio) {
                        evento.preventDefault();
                    }

                    if (primeiroInvalido) {
                        primeiroInvalido.focus();
                    }
                });
            })(formularios[i]);
        }
    }

    /*
     * cadastro.php — compara senha e confirmação com setCustomValidity().
     */
    function initConfirmacaoSenha() {
        var senha = document.getElementById('senha');
        var confirmar = document.getElementById('confirmar-senha');

        if (!senha || !confirmar) {
            return;
        }

        var pai = confirmar.closest('.campo');

        function sincronizar() {
            if (!pai) {
                return;
            }

            if (confirmar.value === '') {
                confirmar.setCustomValidity('');
                pai.classList.remove('campo--ok');
                return;
            }

            if (confirmar.value !== senha.value) {
                confirmar.setCustomValidity('As senhas não coincidem.');
                pai.classList.remove('campo--ok');
                pai.classList.add('campo--erro');
            } else {
                confirmar.setCustomValidity('');
                pai.classList.remove('campo--erro');
                pai.classList.add('campo--ok');
            }
        }

        senha.addEventListener('input', sincronizar);
        confirmar.addEventListener('input', sincronizar);
    }

    /*
     * cadastro.php — alterna os campos de senha entre bolinhas e texto.
     */
    function initMostrarSenhas() {
        var caixa = document.getElementById('mostrar-senhas');
        var senha = document.getElementById('senha');
        var confirmar = document.getElementById('confirmar-senha');

        if (!caixa || !senha || !confirmar) {
            return;
        }

        caixa.addEventListener('change', function () {
            var tipo = caixa.checked ? 'text' : 'password';

            senha.type = tipo;
            confirmar.type = tipo;
        });
    }

    /*
     * Respeita a preferência de movimento reduzido do sistema.
     */
    function initReducedMotion() {
        var consulta = window.matchMedia('(prefers-reduced-motion: reduce)');

        if (consulta.matches) {
            document.body.classList.add('reduzir-movimento');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initContadorIA();
        initContadorSugestoes();
        initSelecionarTodas();
        initConfirmacaoExclusao();
        initConfirmacaoSenha();
        initValidacaoFlyonUI();
        initMostrarSenhas();
        initReducedMotion();
    });
})();
