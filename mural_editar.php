<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/validacoes.php';

exigir_admin($raiz); // só a diretoria edita recados

$pdo = conectar();
$id  = (int) ($_GET['id'] ?? 0);

// 1. Identifica o recado pelo ID
$aviso = executar($pdo, 'SELECT id, titulo, texto, professor_id, urgente FROM avisos WHERE id = :id', [':id' => $id])->fetch();

if (!$aviso) {
    mensagem('erro', 'Recado não encontrado.');
    redirecionar('mural.php');
}

$erros   = [];
$valores = [
    'titulo'       => $aviso['titulo'],
    'texto'        => $aviso['texto'],
    'professor_id' => $aviso['professor_id'] !== null ? (int) $aviso['professor_id'] : null,
    'urgente'      => (int) $aviso['urgente'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        // 2. Valida os novos dados
        $resultado = validar_aviso($pdo, $_POST);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            // 3. UPDATE com prepared statement
            executar($pdo, 'UPDATE avisos SET titulo = :titulo, texto = :texto, professor_id = :professor_id, urgente = :urgente WHERE id = :id', [
                ':titulo'       => $valores['titulo'],
                ':texto'        => $valores['texto'],
                ':professor_id' => $valores['professor_id'],
                ':urgente'      => $valores['urgente'],
                ':id'           => $id,
            ]);
            mensagem('sucesso', 'Recado atualizado no mural.');
            redirecionar('mural.php');
        }
    }
}

$professores = executar($pdo, 'SELECT id, nome FROM professores ORDER BY nome')->fetchAll();

$titulo = 'Editar recado';
$pagina_pergaminho = true;
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="secao">
    <h2>Editar recado</h2>
    <p class="ornamento">✦ ✦ ✦</p>

    <?php if ($erros): ?>
        <div class="alerta erro">
            <strong>Corrija os pontos abaixo:</strong>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="mural_editar.php?id=<?= $id ?>" class="formulario mural-form" novalidate>
        <?= campo_csrf() ?>

        <label>Título
            <input type="text" name="titulo" maxlength="80" value="<?= e($valores['titulo']) ?>">
        </label>

        <label>Recado
            <textarea name="texto" maxlength="300" rows="4"><?= e($valores['texto']) ?></textarea>
        </label>

        <label>Autor
            <select name="professor_id">
                <option value="">Diretoria</option>
                <?php foreach ($professores as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (string) $valores['professor_id'] === (string) $p['id'] ? 'selected' : '' ?>>
                        Prof(a). <?= e($p['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="opcao">
            <input type="checkbox" name="urgente" value="1" <?= (int) $valores['urgente'] === 1 ? 'checked' : '' ?>>
            <span>Coruja correio urgente (aparece no painel da diretoria)</span>
        </label>

        <div class="botoes-acao">
            <button class="botao" type="submit">Salvar alterações</button>
            <a class="botao secundario" href="mural.php">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
