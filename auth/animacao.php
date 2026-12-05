<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/funcoes.php';

exigir_login($raiz);

$aluno = aluno_logado();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partida de Quadribol · Hogwarts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Cinzel:wght@400;700&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/cenario.css">
</head>
<body class="quadribol-pagina logado">
<div class="quadribol-caixa">
    <h1>Partida de Quadribol</h1>
    <p>Bem-vindo, <?= e($aluno['nome']) ?>. O jogo começou!</p>

    <svg class="quadribol-cena" viewBox="0 0 800 450" role="img" aria-label="Bruxo com uniforme de Hogwarts voa numa vassoura e arremessa a goles pelo aro">
        <!-- Céu e campo -->
        <defs>
            <linearGradient id="gCampo" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#2d5a33"/>
                <stop offset="1" stop-color="#173018"/>
            </linearGradient>
        </defs>
        <rect x="0" y="300" width="800" height="150" fill="url(#gCampo)"/>
        <g fill="#f4e7c5" opacity=".8">
            <circle cx="90" cy="60" r="1.6"/><circle cx="210" cy="40" r="1.2"/>
            <circle cx="330" cy="75" r="1.4"/><circle cx="560" cy="45" r="1.6"/>
            <circle cx="740" cy="85" r="1.2"/>
        </g>

        <!-- Título da cena -->
        <text x="400" y="36" text-anchor="middle" fill="#c9a227" font-family="MedievalSharp, cursive" font-size="22">Hogwarts · Quadribol</text>

        <!-- Aro (goles passam por aqui) -->
        <g>
            <line x1="690" y1="272" x2="690" y2="330" stroke="#5a4a2a" stroke-width="6" stroke-linecap="round"/>
            <ellipse class="aro" cx="690" cy="230" rx="12" ry="42" fill="none" stroke="#c9a227" stroke-width="6"/>
        </g>

        <!-- Gol -->
        <text class="gol" x="400" y="150" text-anchor="middle">GOL!</text>

        <!-- Goles (bola vermelha) -->
        <circle class="goles" cx="482" cy="250" r="8" fill="#b3131b" stroke="#3a0505" stroke-width="2"/>

        <!-- Bruxo com uniforme de Hogwarts (túnica preta, camisa branca e gravata vermelha e dourada) -->
        <g transform="translate(200,230)">
            <g class="voo">
                <g class="bruxo-corpo">
                    <!-- Vassoura -->
                    <line x1="-44" y1="50" x2="40" y2="34" stroke="#6b4423" stroke-width="4.5" stroke-linecap="round"/>
                    <path d="M-44 50 L-70 60 L-66 46 L-72 40 Z" fill="#c9a227" stroke="#3c2410" stroke-width="1.5" stroke-linejoin="round"/>
                    <!-- Braço de trás -->
                    <path d="M-14 0 L-22 22" stroke="#101010" stroke-width="8" stroke-linecap="round"/>
                    <circle cx="-22" cy="23" r="4" fill="#f3c9a0"/>
                    <!-- Túnica -->
                    <path d="M-15 -4 L15 -4 L24 34 L-24 34 Z" fill="#101010"/>
                    <!-- Camisa e gravata -->
                    <path d="M-7 -4 L7 -4 L0 7 Z" fill="#f5f5f0"/>
                    <path d="M-2.5 -2 L2.5 -2 L4 18 L0 22 L-4 18 Z" fill="#7f0909"/>
                    <line x1="-3.2" y1="5" x2="3.2" y2="5" stroke="#c9a227" stroke-width="2"/>
                    <line x1="-3.6" y1="11" x2="3.6" y2="11" stroke="#c9a227" stroke-width="2"/>
                    <!-- Cabeça e cabelo -->
                    <circle cx="0" cy="-20" r="11" fill="#f3c9a0"/>
                    <path d="M-11.5 -20 Q-12 -33 0 -32.5 Q12 -33 11.5 -20 Q8 -26 0 -26 Q-8 -26 -11.5 -20 Z" fill="#3b2a1a"/>
                    <circle cx="-4" cy="-20" r="1.3" fill="#111"/>
                    <circle cx="4" cy="-20" r="1.3" fill="#111"/>
                    <path d="M-4 -14 Q0 -11 4 -14" stroke="#7a3b2a" fill="none" stroke-width="1.2"/>
                    <!-- Braço que arremessa (grupo externo guarda a posição, o interno gira) -->
                    <g transform="translate(12,0)">
                        <g class="braco">
                            <path d="M0 0 L10 22" stroke="#101010" stroke-width="8" stroke-linecap="round"/>
                            <circle cx="10" cy="23" r="4" fill="#f3c9a0"/>
                        </g>
                    </g>
                </g>
            </g>
        </g>
    </svg>

    <a class="quadribol-pular" href="../painel.php">Pular animação →</a>
</div>

<script>
    // Depois da jogada, segue para a tela principal
    setTimeout(function () {
        window.location.href = '../painel.php';
    }, 6500);
</script>
</body>
</html>
