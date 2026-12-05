<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/funcoes.php';

$pdo         = conectar();
$casas       = listar_casas($pdo);
$disciplinas = listar_disciplinas($pdo);
$logado      = aluno_logado();

$diferenciais = [
    ['titulo' => 'Banquetes no Grande Salão', 'texto' => 'Refeições servidas todos os dias, com velas flutuantes e um teto que muda conforme o clima.'],
    ['titulo' => 'Sistema de casas',          'texto' => 'Cada bruxo é selecionado para uma das quatro casas, com valores, rivalidades e uma taça para disputar.'],
    ['titulo' => 'Biblioteca Restrita',       'texto' => 'Acervo de livros que se mexem, disponível para alunos que apresentarem autorização por escrito.'],
    ['titulo' => 'Corujaria',                 'texto' => 'Comunicação oficial por corujas. Entregas garantidas, mesmo quando a coruja está de mau humor.'],
    ['titulo' => 'Quadribol',                 'texto' => 'Atividade esportiva com vassouras, artilheiros e apitos. Participação recomendada apenas para quem sabe cair bem.'],
    ['titulo' => 'Campus em castelo',         'texto' => 'Torres, masmorras, estufas, torre de astronomia e um lago cheio de segredos para explorar.'],
];

$titulo = 'Início';
$pagina_video = true; // o vídeo ocupa a tela inteira como fundo
require __DIR__ . '/includes/cabecalho.php';
?>
<video class="video-fundo" autoplay muted loop playsinline preload="auto" aria-hidden="true">
    <source src="assets/video/castelo_tempestade.mp4" type="video/mp4">
</video>

<section class="capa" aria-label="Apresentação da universidade">

    <div class="capa-conteudo">
        <div class="capa-texto">
            <h1>Universidade de Magia e Bruxaria de Hogwarts</h1>
            <p class="slogan">Onde o saber encontra a magia, e o castelo nunca dorme.</p>

            <ul class="especificacoes">
                <li><strong>Casas:</strong> Grifinória, Sonserina, Corvinal e Lufa-Lufa.</li>
                <li><strong>Cursos:</strong> <?= count($disciplinas) ?> disciplinas mágicas.</li>
                <li><strong>Matrícula:</strong> aberta a qualquer bruxo. Entre com seu e-mail e senha.</li>
                <li><strong>Corpo docente:</strong> contratações feitas pela diretoria.</li>
            </ul>

            <button id="botao-som" class="botao secundario botao-som" type="button" aria-pressed="false">🔊 Ativar trovões</button>
        </div>

        <div class="capa-login">
            <?php if ($logado): ?>
                <h2>Bem-vindo de volta, <?= e($logado['nome']) ?>!</h2>
                <p>Você já está dentro do castelo.</p>
                <a class="botao" href="painel.php">Subir ao castelo</a>
            <?php else: ?>
                <h2>Entrar no castelo</h2>
                <form method="post" action="auth/login.php" class="formulario" novalidate>
                    <?= campo_csrf() ?>
                    <label>E-mail
                        <input type="email" name="email" maxlength="120" required>
                    </label>
                    <label>Senha
                        <input type="password" name="senha" maxlength="255" required>
                    </label>
                    <button class="botao" type="submit">Entrar</button>
                </form>
                <p class="ajuda-login">Ainda não é bruxo? <a href="alunos/cadastrar.php">Faça sua matrícula</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<div id="relampago" class="relampago" aria-hidden="true"></div>

<section class="secao">
    <h2>Principais cursos</h2>
    <div class="grade">
        <?php foreach ($disciplinas as $d): ?>
            <article class="cartao">
                <h3><?= e($d['nome']) ?></h3>
                <p><?= e($d['departamento']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao">
    <h2>As quatro casas</h2>
    <div class="grade">
        <?php foreach ($casas as $c): ?>
            <article class="cartao topo-cor" style="border-top-color: <?= e($c['cor']) ?>">
                <h3><?= e($c['nome']) ?></h3>
                <p>Animal símbolo: <?= e($c['animal']) ?></p>
                <p>Fundador: <?= e($c['fundador']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao">
    <h2>Diferenciais</h2>
    <div class="grade">
        <?php foreach ($diferenciais as $item): ?>
            <article class="cartao">
                <h3><?= e($item['titulo']) ?></h3>
                <p><?= e($item['texto']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao">
    <h2>Explore o sistema</h2>
    <div class="botoes">
        <a class="botao" href="instituicao.php">A Universidade</a>
        <a class="botao" href="alunos/listar.php">Bruxos</a>
        <a class="botao" href="professores/listar.php">Professores</a>
        <a class="botao" href="mural.php">Mural de avisos</a>
        <a class="botao" href="chapeu.php">Chapéu Seletor</a>
    </div>
</section>

<script src="js/efeitos.js"></script>
<?php require __DIR__ . '/includes/rodape.php'; ?>
