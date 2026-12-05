<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

exigir_admin($raiz); // excluir professor é restrito à diretoria

$pdo = conectar();
$id  = (int) ($_GET['id'] ?? 0);

// Identifica o registro antes de qualquer ação
$professor = executar($pdo, 'SELECT id, nome FROM professores WHERE id = :id', [':id' => $id])->fetch();

if (!$professor) {
    mensagem('erro', 'Professor não encontrado.');
    redirecionar('listar.php');
}

// Registros ligados por chave estrangeira (recados do mural) impedem a exclusão
$bloqueios = bloqueios_exclusao($pdo, 'professores', $id);

// Exclusão confirmada (POST + token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        mensagem('erro', 'Sua sessão expirou. Tente novamente.');
        redirecionar('excluir.php?id=' . $id);
    }

    if ($bloqueios) {
        mensagem('erro', 'Este professor não pode ser excluído: ' . implode(' ', $bloqueios));
        redirecionar('listar.php');
    }

    executar($pdo, 'DELETE FROM professores WHERE id = :id', [':id' => $id]);

    mensagem('sucesso', 'Professor removido do corpo docente.');
    redirecionar('listar.php');
}

// Tela de confirmação (GET)
$titulo = 'Excluir professor';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Excluir professor</h2>
    <?php if ($bloqueios): ?>
        <div class="alerta erro">
            <strong><?= e($professor['nome']) ?></strong> não pode ser excluído.
            <ul><?php foreach ($bloqueios as $motivo): ?><li><?= e($motivo) ?></li><?php endforeach; ?></ul>
            Remova ou reatribua esses recados antes de excluir o professor.
        </div>
        <a class="botao secundario" href="listar.php">Voltar</a>
    <?php else: ?>
        <div class="alerta aviso">
            Confirma a exclusão de <strong><?= e($professor['nome']) ?></strong> do corpo docente?
            Esta ação não pode ser desfeita.
        </div>

        <form method="post" class="formulario" style="max-width:520px">
            <?= campo_csrf() ?>
            <div style="display:flex; gap:10px; flex-wrap:wrap">
                <button class="botao perigo" type="submit">Sim, excluir</button>
                <a class="botao secundario" href="listar.php">Cancelar</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
