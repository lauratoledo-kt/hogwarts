<?php
declare(strict_types=1);

// Lançamento de pontos das casas (somente diretoria).
$raiz = '';
require_once __DIR__ . '/includes/validacoes.php'; // inclui funcoes.php e validar_lancamento()

exigir_admin($raiz);

$pdo = conectar();

// ---------- Ações (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        mensagem('erro', 'Sua sessão expirou. Envie o formulário novamente.');
        redirecionar('pontos.php');
    }

    if (($_POST['acao'] ?? '') === 'excluir') {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            mensagem('erro', 'Lançamento inválido.');
        } else {
            // Lançamentos não são referenciados por nenhuma chave estrangeira, então podem ser removidos
            executar($pdo, 'DELETE FROM pontos_casas WHERE id = :id', [':id' => $id]);
            mensagem('sucesso', 'Lançamento removido.');
        }
        redirecionar('pontos.php');
    }

    // Lançar pontos: todas as regras ficam em validar_lancamento()
    $resultado = validar_lancamento($pdo, $_POST);
    $dados = $resultado['dados'];

    if ($resultado['erros']) {
        mensagem('erro', implode(' ', $resultado['erros']));
        // Mantém os valores digitados para reexibir no formulário
        $_SESSION['pontos_form'] = [
            'casa_id' => (string) ($_POST['casa_id'] ?? ''),
            'motivo'  => $dados['motivo'],
            'pontos'  => (string) ($_POST['pontos'] ?? ''),
        ];
        redirecionar('pontos.php');
    }

    executar($pdo, 'INSERT INTO pontos_casas (casa_id, motivo, pontos) VALUES (:casa, :motivo, :pontos)', [
        ':casa'    => $dados['casa_id'],
        ':motivo'  => $dados['motivo'],
        ':pontos'  => $dados['pontos'],
    ]);
    unset($_SESSION['pontos_form']);

    $pontos = $dados['pontos'];
    $sinal  = $pontos > 0 ? '+' . $pontos : (string) $pontos;
    mensagem('sucesso', "Lançado: $sinal pontos para a casa escolhida ({$dados['motivo']}).");
    redirecionar('pontos.php');
}

// ---------- Dados para a tela ----------
$form = $_SESSION['pontos_form'] ?? ['casa_id' => '', 'motivo' => '', 'pontos' => ''];
unset($_SESSION['pontos_form']);

$casas = listar_casas($pdo);

$historico = executar($pdo, 'SELECT p.id, p.motivo, p.pontos, p.criado_em, c.nome AS casa, c.cor
                             FROM pontos_casas p INNER JOIN casas c ON c.id = p.casa_id
                             ORDER BY p.criado_em DESC, p.id DESC LIMIT 100')->fetchAll();

$titulo = 'Pontos das Casas';
$css_extra = ['dashboard.css'];
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="boas-vindas">
    <h1>Lançar pontos</h1>
    <p>Pontos positivos premiam a casa; valores negativos são descontos. Os lançamentos aparecem no dashboard.</p>
</section>

<section class="painel form-pontos">
    <h2>Novo lançamento</h2>
    <form method="post" action="pontos.php">
        <?= campo_csrf() ?>
        <input type="hidden" name="acao" value="lancar">

        <label for="casa_id">Casa</label>
        <select name="casa_id" id="casa_id" required>
            <option value="">Escolha uma casa</option>
            <?php foreach ($casas as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (string) $c['id'] === (string) $form['casa_id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="motivo">Motivo</label>
        <input type="text" name="motivo" id="motivo" maxlength="120" required
               placeholder="Ex.: Vitória no duelo de Defesa" value="<?= e($form['motivo']) ?>">

        <label for="pontos">Pontos <small>(use sinal de menos para desconto)</small></label>
        <input type="number" name="pontos" id="pontos" min="-500" max="500" step="1" required
               placeholder="Ex.: 20 ou -10" value="<?= e($form['pontos']) ?>">

        <button type="submit" class="botao">Lançar pontos</button>
    </form>
</section>

<section class="painel">
    <h2>Histórico <small>últimos 100 lançamentos</small></h2>
    <?php if (!$historico): ?>
        <p class="vazio">Nenhum lançamento ainda.</p>
    <?php else: ?>
        <table class="tabela-pontos">
            <thead>
                <tr><th>Data</th><th>Casa</th><th>Motivo</th><th class="num">Pontos</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $h): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($h['criado_em'])) ?></td>
                        <td><span class="bolinha" style="background: <?= e($h['cor']) ?>"></span><?= e($h['casa']) ?></td>
                        <td><?= e($h['motivo']) ?></td>
                        <td class="num <?= (int) $h['pontos'] < 0 ? 'negativo' : 'positivo' ?>"><?= (int) $h['pontos'] > 0 ? '+' : '' ?><?= (int) $h['pontos'] ?></td>
                        <td>
                            <form method="post" action="pontos.php" onsubmit="return confirm('Remover este lançamento? Não dá para desfazer.');">
                                <?= campo_csrf() ?>
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                                <button type="submit" class="botao perigo pequeno">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
