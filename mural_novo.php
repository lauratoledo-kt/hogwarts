<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/validacoes.php';

exigir_admin($raiz); // só a diretoria afixa recados

$pdo      = conectar();
$erros    = [];
$valores  = ['titulo' => '', 'texto' => '', 'professor_id' => null, 'urgente' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        $resultado = validar_aviso($pdo, $_POST);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            executar($pdo, 'INSERT INTO avisos (titulo, texto, professor_id, urgente) VALUES (:titulo, :texto, :professor_id, :urgente)', [
                ':titulo'       => $valores['titulo'],
                ':texto'        => $valores['texto'],
                ':professor_id' => $valores['professor_id'],
                ':urgente'      => $valores['urgente'],
            ]);
            mensagem('sucesso', 'Recado afixado no mural.');
            redirecionar('mural.php');
        }
    }
}

$professores = executar($pdo, 'SELECT id, nome FROM professores ORDER BY nome')->fetchAll();

$titulo = 'Afixar recado';
$pagina_pergaminho = true;
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="secao">
    <h2>Afixar novo recado</h2>
    <p class="ornamento">✦ ✦ ✦</p>
    <p>O recado aparece no mural assinado por um professor ou pela diretoria.</p>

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

    <form method="post" action="mural_novo.php" class="formulario mural-form" novalidate>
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
            <button class="botao" type="submit">Afixar no mural</button>
            <a class="botao secundario" href="mural.php">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
