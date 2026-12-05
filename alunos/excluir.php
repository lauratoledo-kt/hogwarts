<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

exigir_aluno_ou_admin($raiz);

$pdo    = conectar();
$logado = aluno_logado();
$id     = (int) ($_GET['id'] ?? 0);

// Regra: a diretoria remove qualquer aluno; o aluno só a própria matrícula.
if (!pode_gerenciar_aluno($id)) {
    mensagem('erro', 'Você só pode excluir o seu próprio cadastro.');
    redirecionar('listar.php');
}

// Nome diferente de $aluno: o cabeçalho sobrescreve $aluno com o aluno logado
$matricula = executar($pdo, 'SELECT id, nome FROM alunos WHERE id = :id', [':id' => $id])->fetch();

if (!$matricula) {
    mensagem('erro', 'Cadastro não encontrado.');
    redirecionar('listar.php');
}

$excluindo_proprio = $logado !== null && (int) $logado['id'] === $id;

// Exclusão confirmada (POST com token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        mensagem('erro', 'Sua sessão expirou. Tente novamente.');
        redirecionar('excluir.php?id=' . $id);
    }

    executar($pdo, 'DELETE FROM alunos WHERE id = :id', [':id' => $id]);

    if ($excluindo_proprio) {
        unset($_SESSION['aluno']);
        mensagem('sucesso', 'Matrícula excluída. Esperamos vê-lo de volta algum dia.');
    } else {
        mensagem('sucesso', 'Matrícula de ' . $matricula['nome'] . ' excluída.');
    }
    redirecionar('listar.php');
}

// Tela de confirmação (GET)
$titulo = 'Excluir matrícula';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Excluir matrícula</h2>
    <div class="alerta aviso">
        Tem certeza que deseja excluir a matrícula de <strong><?= e($matricula['nome']) ?></strong>?
        Esta ação não pode ser desfeita.
        <?php if ($excluindo_proprio): ?>
            Você será desconectado.
        <?php endif; ?>
    </div>

    <form method="post" class="formulario" style="max-width:520px">
        <?= campo_csrf() ?>
        <div style="display:flex; gap:10px; flex-wrap:wrap">
            <button class="botao perigo" type="submit">Sim, excluir</button>
            <a class="botao secundario" href="listar.php">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
