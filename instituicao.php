<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/brasao.php';

$pdo = conectar();

// Cursos, casas e professores vêm do banco, então a página acompanha os cadastros
$casas       = listar_casas($pdo);
$cursos      = listar_disciplinas($pdo);
$professores = executar($pdo, 'SELECT p.nome, p.anos_magisterio, d.nome AS disciplina
                               FROM professores p
                               INNER JOIN disciplinas d ON d.id = p.disciplina_id
                               ORDER BY p.anos_magisterio DESC, p.nome ASC')->fetchAll();

$titulo = 'A Universidade';
$pagina_pergaminho = true;
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="secao">
    <h2>A Universidade</h2>
    <p class="ornamento">✦ ✦ ✦</p>

    <h3>Nossa história</h3>
    <p class="capitular">Há mais de mil anos, quando os castelos ainda guardavam segredos em vez de ingressos, quatro bruxas e bruxos
        fundadores decidiram reunir o saber mágico num só lugar. Escolheram um castelo escondido nas montanhas,
        cercado por um lago profundo e por uma floresta que ninguém deve atravessar sozinho. Desde então, cada
        geração de bruxos chega com medo, sai com histórias e volta sempre que pode.</p>

    <h3>Missão, visão e valores</h3>
    <div class="cartoes-missao">
        <div class="cartao-missao">
            <span class="icone">🎯</span>
            <h3>Missão</h3>
            <p>Formar bruxos responsáveis, criativos e curiosos, capazes de usar a magia para proteger os outros e
                melhorar o mundo ao redor.</p>
        </div>
        <div class="cartao-missao">
            <span class="icone">🔭</span>
            <h3>Visão</h3>
            <p>Ser reconhecida como a escola de magia que ensina tanto o encantamento quanto a ética por trás dele.</p>
        </div>
        <div class="cartao-missao">
            <span class="icone">📜</span>
            <h3>Valores</h3>
            <ul class="lista-ornamentada">
                <li><strong>Coragem</strong> para enfrentar o que assusta</li>
                <li><strong>Lealdade</strong> aos amigos e à casa</li>
                <li><strong>Sabedoria</strong> para estudar antes de conjurar</li>
                <li><strong>Astúcia</strong> para usar a inteligência a seu favor</li>
                <li><strong>Respeito</strong> a todas as criaturas, até as que mordem</li>
            </ul>
        </div>
    </div>
</section>

<section class="secao">
    <h2>Os quatro fundadores</h2>
    <p class="citacao">"Cada um de nós trouxe um pedaço diferente do saber. Juntos, fizemos um castelo inteiro."</p>
    <div class="fundadores">
        <?php foreach ($casas as $c): ?>
            <article class="fundador">
                <svg class="fundador-brasao" viewBox="0 0 100 120" role="img" aria-label="Brasão da casa <?= e($c['nome']) ?>">
                    <?= brasao_grupo($c['nome'], $c['cor'], 'fund-' . (int) $c['id']) ?>
                </svg>
                <p class="casa-nome"><?= e($c['nome']) ?></p>
                <h3><?= e($c['fundador']) ?></h3>
                <p class="detalhe">Animal símbolo: <?= e($c['animal']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao">
    <h2>Estrutura</h2>
    <p>O castelo é organizado em quatro casas, cada uma com salão comunal, dormitórios e uma rotina própria.
        A administração fica a cargo do Conselho de Diretores, que reúne os professores mais antigos e um
        chapéu que escolhe as casas com base na personalidade de cada aluno.</p>
</section>

<section class="secao">
    <h2>Cursos oferecidos</h2>
    <ul class="grade-itens">
        <?php foreach ($cursos as $c): ?>
            <li><strong><?= e($c['nome']) ?></strong><br><span class="detalhe"><?= e($c['departamento']) ?></span></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="secao">
    <h2>Corpo docente</h2>
    <ul class="lista-ornamentada">
        <?php foreach ($professores as $p): ?>
            <li><strong><?= e($p['nome']) ?></strong>, professor(a) de <?= e($p['disciplina']) ?>
                (<?= (int) $p['anos_magisterio'] ?> anos de magistério)</li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="secao">
    <h2>Unidades</h2>
    <ul class="grade-itens">
        <li><strong>🕯️ Grande Salão:</strong> refeições, cerimônias e anúncios oficiais.</li>
        <li><strong>📚 Biblioteca Restrita:</strong> acervo com livros que exigem autorização.</li>
        <li><strong>🧪 Masmorras:</strong> salas de aula de Poções, com ventilação duvidosa.</li>
        <li><strong>🔭 Torre de Astronomia:</strong> observação do céu noturno, às terças e sextas.</li>
        <li><strong>🌿 Estufas:</strong> plantas mágicas, algumas delas bem barulhentas.</li>
        <li><strong>🌊 Lago Negro:</strong> aulas de exploração aquática, com permissão especial.</li>
    </ul>
</section>

<section class="secao">
    <h2>Curiosidades</h2>
    <ul class="lista-ornamentada">
        <li>As escadas do castelo mudam de direção, então pontualidade é uma virtude a ser estudada.</li>
        <li>O Grande Salão tem teto encantado que reproduz o céu lá de fora.</li>
        <li>Os retratos dos antigos diretores conversam entre si, e raramente concordam.</li>
        <li>Um pergaminho guarda o mapa de todo o castelo, mas só revela o que você precisa ver.</li>
    </ul>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
