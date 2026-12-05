<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/funcoes.php';

exigir_login($raiz);

$pdo   = conectar();
$aluno = aluno_logado();

$dados = executar($pdo, 'SELECT c.nome AS casa, c.cor AS cor, a.ano
                         FROM alunos a INNER JOIN casas c ON c.id = a.casa_id
                         WHERE a.id = :id', [':id' => $aluno['id']])->fetch();

require_once __DIR__ . '/includes/brasao.php';

$titulo = 'Castelo';
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="boas-vindas">
    <h1>Bem-vindo ao castelo, <?= e($aluno['nome']) ?>!</h1>
    <?php if ($dados): ?>
        <div class="casa-destaque">
            <svg class="brasao-mini" viewBox="0 0 100 120" role="img" aria-label="Brasão da casa <?= e($dados['casa']) ?>">
                <?= brasao_grupo($dados['casa'], $dados['cor'], 'mini') ?>
            </svg>
            <p>Você é da <strong style="color: #ecb939"><?= e($dados['casa']) ?></strong>, no <?= (int) $dados['ano'] ?>º ano.</p>
        </div>
    <?php endif; ?>
</section>

<div class="painel-castelo">
    <svg viewBox="0 -40 1200 540" role="img" aria-label="Castelo de Hogwarts em cima de um penhasco, sob um céu noturno">
        <defs>
            <linearGradient id="gCeu" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#0a1230"/>
                <stop offset=".6" stop-color="#2b2350"/>
                <stop offset="1" stop-color="#7a4a5a"/>
            </linearGradient>
            <radialGradient id="gLua" cx=".5" cy=".5" r=".5">
                <stop offset="0" stop-color="#fff6d6" stop-opacity=".35"/>
                <stop offset="1" stop-color="#fff6d6" stop-opacity="0"/>
            </radialGradient>
            <pattern id="gAmeias" width="20" height="14" patternUnits="userSpaceOnUse">
                <rect width="12" height="14" fill="#3a3450"/>
            </pattern>
        </defs>

        <!-- Céu -->
        <rect x="0" y="-40" width="1200" height="540" fill="url(#gCeu)"/>
        <circle cx="1040" cy="90" r="90" fill="url(#gLua)"/>
        <circle cx="1040" cy="90" r="38" fill="#f4e7c5" opacity=".92"/>

        <!-- Estrelas -->
        <g fill="#fff6d6">
            <circle class="estrela" cx="80" cy="40" r="1.8"/>
            <circle class="estrela" cx="210" cy="-10" r="1.4" style="animation-delay:.8s"/>
            <circle class="estrela" cx="340" cy="60" r="1.6" style="animation-delay:1.6s"/>
            <circle class="estrela" cx="520" cy="10" r="1.2" style="animation-delay:.4s"/>
            <circle class="estrela" cx="680" cy="-18" r="1.8" style="animation-delay:2s"/>
            <circle class="estrela" cx="860" cy="30" r="1.4" style="animation-delay:1.2s"/>
            <circle class="estrela" cx="1120" cy="-12" r="1.6" style="animation-delay:.6s"/>
            <circle class="estrela" cx="150" cy="130" r="1.2" style="animation-delay:2.4s"/>
            <circle class="estrela" cx="1150" cy="150" r="1.3" style="animation-delay:1s"/>
        </g>

        <!-- Nuvens -->
        <g fill="#ffffff" opacity=".07">
            <ellipse cx="260" cy="120" rx="190" ry="26"/>
            <ellipse cx="700" cy="80" rx="240" ry="30"/>
            <ellipse cx="1000" cy="200" rx="200" ry="24"/>
        </g>

        <!-- Montanhas ao fundo -->
        <path d="M0 320 L140 220 L260 300 L380 200 L520 300 L640 230 L780 310 L900 210 L1040 300 L1200 240 L1200 400 L0 400 Z" fill="#1b1838"/>

        <!-- Castelo (apoiado no topo do penhasco, base em y = 262) -->
        <g>
            <!-- Muralha com ameias -->
            <rect x="400" y="200" width="500" height="62" fill="#3a3450"/>
            <rect x="400" y="190" width="500" height="12" fill="url(#gAmeias)"/>

            <!-- Torres laterais -->
            <rect x="410" y="150" width="46" height="112" fill="#3a3450"/>
            <path d="M402 150 L433 108 L464 150 Z" fill="#2d2440"/>
            <rect x="860" y="130" width="50" height="132" fill="#3a3450"/>
            <path d="M852 130 L885 92 L918 130 Z" fill="#2d2440"/>

            <!-- Torres altas -->
            <rect x="470" y="60" width="56" height="202" fill="#3a3450"/>
            <path d="M462 60 L498 10 L534 60 Z" fill="#2d2440"/>
            <line x1="498" y1="10" x2="498" y2="-22" stroke="#c9b58a" stroke-width="2"/>
            <polygon class="bandeira" points="498,-22 524,-15 498,-8" fill="#7f0909"/>

            <rect x="760" y="40" width="64" height="222" fill="#3a3450"/>
            <path d="M752 40 L792 5 L832 40 Z" fill="#2d2440"/>
            <line x1="792" y1="5" x2="792" y2="-28" stroke="#c9b58a" stroke-width="2"/>
            <polygon class="bandeira" points="792,-28 818,-21 792,-14" fill="#1a6b3c"/>

            <!-- Torre central (keep) -->
            <rect x="600" y="120" width="130" height="142" fill="#3a3450"/>
            <path d="M590 120 L665 40 L740 120 Z" fill="#2d2440"/>
            <line x1="665" y1="40" x2="665" y2="10" stroke="#c9b58a" stroke-width="2"/>
            <polygon class="bandeira" points="665,10 691,17 665,24" fill="#ecb939"/>

            <!-- Portão -->
            <path d="M580 262 L580 240 Q592 224 604 240 L604 262 Z" fill="#120e1e"/>

            <!-- Janelas iluminadas -->
            <g fill="#ffd27a">
                <rect x="620" y="150" width="8" height="14"/>
                <rect x="690" y="150" width="8" height="14"/>
                <rect x="656" y="200" width="8" height="14"/>
                <rect x="490" y="110" width="8" height="14"/>
                <rect x="490" y="164" width="8" height="14"/>
                <rect x="785" y="80" width="8" height="14"/>
                <rect x="785" y="140" width="8" height="14"/>
                <rect x="785" y="196" width="8" height="14"/>
                <rect x="424" y="180" width="8" height="14"/>
                <rect x="882" y="170" width="8" height="14"/>
                <rect x="450" y="222" width="8" height="14"/>
                <rect x="820" y="222" width="8" height="14"/>
                <rect x="530" y="222" width="8" height="14"/>
            </g>
        </g>

        <!-- Penhasco (rocha escura) -->
        <path d="M0 400 L120 330 L250 320 L330 280 L430 262 L900 262 L970 290 L1080 318 L1200 350 L1200 520 L0 520 Z" fill="#2a2622"/>
        <path d="M120 360 L260 350 M600 300 L700 296 M180 420 L300 410 M900 340 L1040 336" stroke="#3d3731" stroke-width="3" fill="none"/>

        <!-- Brasão da casa do aluno, junto ao castelo -->
        <?php if ($dados): ?>
            <g transform="translate(548,292)">
                <?= brasao_grupo($dados['casa'], $dados['cor'], 'cena') ?>
            </g>
        <?php endif; ?>

        <!-- Névoa na base -->
        <ellipse cx="600" cy="300" rx="620" ry="22" fill="#e9d7ff" opacity=".08"/>
    </svg>
</div>

<section class="secao">
    <h2>Escolha seu caminho</h2>
    <div class="menu-cartoes">
        <a href="alunos/listar.php"><article class="cartao"><h3>Bruxos</h3><p>Veja os alunos matriculados, pesquise e filtre.</p></article></a>
        <a href="professores/listar.php"><article class="cartao"><h3>Corpo docente</h3><p>Conheça os professores e suas disciplinas.</p></article></a>
        <a href="alunos/editar.php?id=<?= (int) $aluno['id'] ?>"><article class="cartao"><h3>Minha matrícula</h3><p>Atualize seus dados ou sua situação.</p></article></a>
        <a href="instituicao.php"><article class="cartao"><h3>A Universidade</h3><p>História, valores, unidades e curiosidades.</p></article></a>
    </div>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
