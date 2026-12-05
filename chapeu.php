<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/brasao.php';

$pdo = conectar();

// Cada resposta soma pontos para uma casa: g = Grifinória, s = Sonserina, c = Corvinal, l = Lufa-Lufa
$perguntas = [
    ['Qual destas qualidades você mais admira?', [
        'g' => 'Coragem para enfrentar o perigo',
        's' => 'Ambição para chegar onde quer',
        'c' => 'Sabedoria para entender os segredos',
        'l' => 'Lealdade aos amigos',
    ]],
    ['Num fim de semana livre, você prefere...', [
        'g' => 'Treinar duelos com os colegas',
        's' => 'Estudar as lendas proibidas',
        'c' => 'Ler na biblioteca até tarde',
        'l' => 'Cuidar das plantas da estufa',
    ]],
    ['Qual frase define você melhor?', [
        'g' => 'Ousar é o primeiro passo',
        's' => 'Os fins justificam os meios',
        'c' => 'Saber é o maior tesouro',
        'l' => 'Trabalho duro sempre vence',
    ]],
    ['Se encontrasse uma criatura estranha, você...', [
        'g' => 'Enfrentaria de frente',
        's' => 'Observaria em silêncio',
        'c' => 'Pesquisaria tudo sobre ela',
        'l' => 'Ajudaria a encontrar um abrigo',
    ]],
    ['Qual lugar do castelo você escolheria?', [
        'g' => 'A torre mais alta, com vista para tudo',
        's' => 'A masmorra fria e silenciosa',
        'c' => 'A torre de astronomia',
        'l' => 'A cozinha quentinha perto das estufas',
    ]],
];

// Em caso de empate, vence a primeira casa desta lista
$ordem_desempate = ['g', 'c', 'l', 's'];

$descricoes = [
    'g' => 'Corajoso, leal e cheio de ousadia. A Grifinória valoriza quem enfrenta o perigo de cabeça erguida.',
    's' => 'Ambicioso e astuto. A Sonserina recompensa quem sabe usar a inteligência para chegar onde quer.',
    'c' => 'Curioso e sábio. A Corvinal é o lar de quem ama livros, enigmas e descobertas.',
    'l' => 'Leal, paciente e trabalhador. A Lufa-Lufa acolhe quem valoriza a amizade e o esforço.',
];

$nomes_casas = ['g' => 'Grifinória', 's' => 'Sonserina', 'c' => 'Corvinal', 'l' => 'Lufa-Lufa'];

$erro      = '';
$casa      = null;   // dados da casa do resultado (linha da tabela casas)
$chave     = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respostas = $_POST['resp'] ?? null;

    // Valida: todas as perguntas respondidas e só com opções existentes
    if (!is_array($respostas) || count($respostas) !== count($perguntas)) {
        $erro = 'Responda todas as perguntas para o Chapéu decidir.';
    } else {
        $pontos = ['g' => 0, 's' => 0, 'c' => 0, 'l' => 0];
        foreach ($perguntas as $i => $pergunta) {
            $resposta = $respostas[$i] ?? '';
            if (!is_string($resposta) || !isset($pergunta[1][$resposta])) {
                $erro = 'Alguma resposta não é válida. Tente novamente.';
                break;
            }
            $pontos[$resposta]++;
        }

        if ($erro === '') {
            $maximo = max($pontos);
            foreach ($ordem_desempate as $candidata) {
                if ($pontos[$candidata] === $maximo) {
                    $chave = $candidata;
                    break;
                }
            }
            $casa = executar($pdo, 'SELECT nome, cor, animal, fundador FROM casas WHERE nome = :nome', [
                ':nome' => $nomes_casas[$chave],
            ])->fetch();
        }
    }
}

$titulo = 'Chapéu Seletor';
$pagina_pergaminho = true;
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="secao chapeu">
    <h2>O Chapéu Seletor</h2>
    <p class="ornamento">✦ ✦ ✦</p>

<?php if ($casa): ?>
    <div class="resultado-chapeu">
        <svg class="brasao-resultado" viewBox="0 0 100 120" role="img" aria-label="Brasão da casa <?= e($casa['nome']) ?>">
            <?= brasao_grupo($casa['nome'], $casa['cor'], 'resultado') ?>
        </svg>
        <div>
            <p class="chapeu-fala">Hmm... interessante. Sem dúvida, a sua casa é</p>
            <h3 class="casa-resultado" style="color: <?= e($casa['cor']) ?>"><?= e($casa['nome']) ?>!</h3>
            <p><?= e($descricoes[$chave]) ?></p>
            <p class="detalhe">Fundador: <?= e($casa['fundador']) ?> · Animal símbolo: <?= e($casa['animal']) ?></p>
            <div class="botoes">
                <a class="botao" href="alunos/cadastrar.php">Quero me matricular</a>
                <a class="botao secundario" href="chapeu.php">Refazer o teste</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <p>Coloque o chapéu, responda às cinco perguntas e descubra a sua casa. Ele não erra... pelo menos não muito.</p>

    <?php if ($erro !== ''): ?>
        <div class="alerta erro"><?= e($erro) ?></div>
    <?php endif; ?>

    <form method="post" action="chapeu.php" class="formulario chapeu-form" novalidate>
        <?php foreach ($perguntas as $i => [$enunciado, $opcoes]): ?>
            <fieldset class="pergunta">
                <legend><?= ($i + 1) ?>. <?= e($enunciado) ?></legend>
                <?php foreach ($opcoes as $valor => $texto): ?>
                    <label class="opcao">
                        <input type="radio" name="resp[<?= $i ?>]" value="<?= e($valor) ?>">
                        <span><?= e($texto) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <button class="botao" type="submit">Descobrir minha casa</button>
    </form>
<?php endif; ?>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
