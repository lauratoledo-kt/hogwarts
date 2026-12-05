/*
 * Efeitos sonoros da capa: vento contínuo e trovões gerados por código (Web Audio API).
 * Nenhum arquivo de áudio é usado. O som só começa depois de um clique,
 * porque os navegadores bloqueiam áudio automático.
 */
(function () {
    'use strict';

    var botao = document.getElementById('botao-som');
    var flash = document.getElementById('relampago');
    if (!botao) {
        return;
    }

    var contexto = null;
    var vento = null;
    var agendamento = null;
    var ligado = false;

    function criarRuido(segundos) {
        var quantidade = Math.floor(contexto.sampleRate * segundos);
        var buffer = contexto.createBuffer(1, quantidade, contexto.sampleRate);
        var dados = buffer.getChannelData(0);
        for (var i = 0; i < quantidade; i++) {
            dados[i] = Math.random() * 2 - 1;
        }
        return buffer;
    }

    function iniciarVento() {
        var fonte = contexto.createBufferSource();
        fonte.buffer = criarRuido(4);
        fonte.loop = true;

        var filtro = contexto.createBiquadFilter();
        filtro.type = 'lowpass';
        filtro.frequency.value = 420;

        var ganho = contexto.createGain();
        ganho.gain.value = 0.07;

        fonte.connect(filtro).connect(ganho).connect(contexto.destination);
        fonte.start();
        vento = fonte;
    }

    function piscarCeu() {
        if (!flash) {
            return;
        }
        flash.classList.add('ativo');
        setTimeout(function () {
            flash.classList.remove('ativo');
        }, 120);
    }

    // Estalo seco do raio, antes do estrondo
    function estalo(quando) {
        var duracao = 0.18;
        var fonte = contexto.createBufferSource();
        fonte.buffer = criarRuido(duracao);

        var filtro = contexto.createBiquadFilter();
        filtro.type = 'highpass';
        filtro.frequency.value = 1400;

        var ganho = contexto.createGain();
        ganho.gain.setValueAtTime(0.0001, quando);
        ganho.gain.exponentialRampToValueAtTime(0.5, quando + 0.005);
        ganho.gain.exponentialRampToValueAtTime(0.0001, quando + duracao);

        fonte.connect(filtro).connect(ganho).connect(contexto.destination);
        fonte.start(quando);
    }

    // Estrondo grave e longo
    function trovao() {
        var agora = contexto.currentTime;
        var duracao = 3 + Math.random() * 2.5;

        var fonte = contexto.createBufferSource();
        fonte.buffer = criarRuido(duracao);

        var filtro = contexto.createBiquadFilter();
        filtro.type = 'lowpass';
        filtro.frequency.setValueAtTime(240 + Math.random() * 120, agora);
        filtro.frequency.exponentialRampToValueAtTime(60, agora + duracao);

        var ganho = contexto.createGain();
        ganho.gain.setValueAtTime(0.0001, agora);
        ganho.gain.exponentialRampToValueAtTime(0.9, agora + 0.08);
        ganho.gain.exponentialRampToValueAtTime(0.0001, agora + duracao);

        fonte.connect(filtro).connect(ganho).connect(contexto.destination);
        fonte.start(agora);

        estalo(agora);
        piscarCeu();
    }

    function agendarProximoTrovao() {
        var espera = 6000 + Math.random() * 8000;
        agendamento = setTimeout(function () {
            if (!ligado) {
                return;
            }
            trovao();
            agendarProximoTrovao();
        }, espera);
    }

    function ligar() {
        if (!contexto) {
            var Contexto = window.AudioContext || window.webkitAudioContext;
            if (!Contexto) {
                botao.textContent = 'Som não suportado neste navegador';
                botao.disabled = true;
                return;
            }
            contexto = new Contexto();
        }
        contexto.resume();
        if (!vento) {
            iniciarVento();
        }
        ligado = true;
        setTimeout(trovao, 800);
        agendarProximoTrovao();
        botao.textContent = '🔇 Desligar som';
        botao.setAttribute('aria-pressed', 'true');
    }

    function desligar() {
        ligado = false;
        clearTimeout(agendamento);
        if (contexto) {
            contexto.suspend();
        }
        botao.textContent = '🔊 Ativar trovões';
        botao.setAttribute('aria-pressed', 'false');
    }

    botao.addEventListener('click', function () {
        try {
            if (ligado) {
                desligar();
            } else {
                ligar();
            }
        } catch (erro) {
            botao.textContent = 'Não foi possível ativar o som';
        }
    });
})();
