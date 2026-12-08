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
        var botaoTodas = document.getElementById('selecionar-todas');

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

        if (botaoTodas) {
            botaoTodas.addEventListener('click', function () {
                var j;

                for (j = 0; j < caixas.length; j++) {
                    caixas[j].checked = true;
                }

                atualizar();
            });
        }

        atualizar();

        // DESIGN.md §9.1: foco no primeiro checkbox ao chegar em T14.
        caixas[0].focus();
    }

    /*
     * login.php e cadastro.php — validação client-side no padrão do FlyonUI.
     *
     * Os formulários usam novalidate: quem bloqueia o envio é este código,
     * repetindo a validação que o PHP também faz no servidor. A classe
     * .validate liga a exibição das mensagens de erro/sucesso.
     */
    function initValidacaoFlyonUI() {
        var formularios = document.querySelectorAll('form.needs-validation');
        var i;

        for (i = 0; i < formularios.length; i++) {
            (function (formulario) {
                var senha = formulario.querySelector('#senha');
                var confirmar = formulario.querySelector('#confirmar_senha');
                var temConfirmacao = senha && confirmar;

                function sincronizarConfirmacao() {
                    if (!temConfirmacao) {
                        return;
                    }

                    if (confirmar.value !== senha.value) {
                        confirmar.setCustomValidity('As senhas não coincidem.');
                    } else {
                        confirmar.setCustomValidity('');
                    }
                }

                if (temConfirmacao) {
                    senha.addEventListener('input', sincronizarConfirmacao);
                    confirmar.addEventListener('input', sincronizarConfirmacao);
                    sincronizarConfirmacao();
                }

                formulario.addEventListener('submit', function (evento) {
                    sincronizarConfirmacao();

                    if (!formulario.checkValidity()) {
                        evento.preventDefault();
                        formulario.classList.add('validate');

                        var primeiroInvalido = formulario.querySelector(
                            'input:invalid, select:invalid, textarea:invalid'
                        );

                        if (primeiroInvalido) {
                            primeiroInvalido.focus();
                        }
                    }
                });
            })(formularios[i]);
        }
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
        initValidacaoFlyonUI();
        initReducedMotion();
    });
})();
