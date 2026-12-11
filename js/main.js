/* CAPELA: comportamentos compartilhados (menu mobile, abas, impressão). Sem dependências. */
(function () {
    'use strict';

    /* ---------- Menu hambúrguer (telas < 768px) ---------- */
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('menu-principal');
    var closeBtn = document.querySelector('.nav-close');
    var overlay = document.querySelector('.nav-overlay');

    function abrirMenu() {
        nav.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        overlay.hidden = false;
        document.body.classList.add('menu-aberto');
        var primeiroLink = nav.querySelector('a');
        /* espera o painel ficar visível (transição de visibility) para mover o foco */
        if (primeiroLink) setTimeout(function () { primeiroLink.focus(); }, 80);
    }

    function fecharMenu(devolverFoco) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        overlay.hidden = true;
        document.body.classList.remove('menu-aberto');
        if (devolverFoco) toggle.focus();
    }

    if (toggle && nav && closeBtn && overlay) {
        toggle.addEventListener('click', function () {
            if (nav.classList.contains('is-open')) fecharMenu(true); else abrirMenu();
        });
        closeBtn.addEventListener('click', function () { fecharMenu(true); });
        overlay.addEventListener('click', function () { fecharMenu(true); });
        nav.addEventListener('click', function (ev) {
            if (ev.target.closest('a')) fecharMenu(false);
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && nav.classList.contains('is-open')) fecharMenu(true);
        });
        window.matchMedia('(min-width: 768px)').addEventListener('change', function (mq) {
            if (mq.matches) fecharMenu(false);
        });
    }

    /* ---------- Abas acessíveis (role="tablist") ---------- */
    document.querySelectorAll('[role="tablist"]').forEach(function (lista) {
        var abas = Array.prototype.slice.call(lista.querySelectorAll('[role="tab"]'));

        function ativar(aba, focar, atualizarEndereco) {
            abas.forEach(function (a) {
                var ativa = a === aba;
                a.setAttribute('aria-selected', ativa ? 'true' : 'false');
                a.tabIndex = ativa ? 0 : -1;
                var painel = document.getElementById(a.getAttribute('aria-controls'));
                if (painel) painel.hidden = !ativa;
            });
            if (focar) aba.focus();
            if (atualizarEndereco && aba.dataset.hash && history.replaceState) {
                history.replaceState(null, '', '#' + aba.dataset.hash);
            }
        }

        abas.forEach(function (aba, i) {
            aba.addEventListener('click', function () { ativar(aba, false, true); });
            aba.addEventListener('keydown', function (ev) {
                var alvo = null;
                if (ev.key === 'ArrowRight') alvo = abas[(i + 1) % abas.length];
                if (ev.key === 'ArrowLeft') alvo = abas[(i - 1 + abas.length) % abas.length];
                if (ev.key === 'Home') alvo = abas[0];
                if (ev.key === 'End') alvo = abas[abas.length - 1];
                if (alvo) { ev.preventDefault(); ativar(alvo, true, true); }
            });
        });

        /* Estado inicial: a aba indicada no endereço (#integrantes ou #integrante-xyz)
           ou a marcada com aria-selected="true". Sem JavaScript, todos os painéis ficam visíveis. */
        var hash = decodeURIComponent(window.location.hash.replace('#', ''));
        var inicial = null;
        var alvoEl = hash ? document.getElementById(hash) : null;
        if (hash) {
            inicial = abas.filter(function (a) { return a.dataset.hash === hash; })[0] || null;
            if (!inicial && alvoEl) {
                var painel = alvoEl.closest('[role="tabpanel"]');
                if (painel) inicial = abas.filter(function (a) { return a.getAttribute('aria-controls') === painel.id; })[0] || null;
            }
        }
        if (inicial) {
            ativar(inicial, false, false);
            if (alvoEl && alvoEl.getAttribute('role') !== 'tabpanel') {
                /* O alvo estava escondido quando o navegador tentou rolar até ele:
                   rola de novo, sem animação, depois que a página termina de carregar. */
                var rolar = function () { alvoEl.scrollIntoView({ block: 'start', behavior: 'instant' }); };
                if (document.readyState === 'complete') rolar();
                else window.addEventListener('load', rolar);
            }
        } else {
            ativar(abas.filter(function (a) { return a.getAttribute('aria-selected') === 'true'; })[0] || abas[0], false, false);
        }
    });

    /* ---------- Botão de impressão ---------- */
    document.querySelectorAll('[data-imprimir]').forEach(function (botao) {
        botao.addEventListener('click', function () { window.print(); });
    });
})();
