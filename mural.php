<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/validacoes.php';

$pdo   = conectar();
$admin = admin_logado();

// Única ação de escrita nesta página: remover recado (só diretoria).
// Para afixar, a diretoria usa mural_novo.php.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($admin === null) {
        mensagem('erro', 'Somente a diretoria pode alterar o mural.');
        redirecionar('mural.php');
    }
    if (!csrf_valido()) {
        mensagem('erro', 'Sua sessão expirou. Tente novamente.');
        redirecionar('mural.php');
    }

    $id = texto_limpo($_POST, 'id');
    if (ctype_digit($id)) {
        executar($pdo, 'DELETE FROM avisos WHERE id = :id', [':id' => (int) $id]);
        mensagem('sucesso', 'Recado removido do mural.');
    }
    redirecionar('mural.php');
}

$avisos = executar($pdo, 'SELECT a.id, a.titulo, a.texto, a.criado_em, p.nome AS autor
                          FROM avisos a
                          LEFT JOIN professores p ON p.id = a.professor_id
                          ORDER BY a.criado_em DESC, a.id DESC')->fetchAll();

$titulo = 'Mural de avisos';
$pagina_pergaminho = true;
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="secao">
    <h2>Mural de avisos</h2>
    <p class="ornamento">✦ ✦ ✦</p>
    <p>Recados dos professores e da diretoria, afixados no salão principal.</p>

    <?php if ($admin): ?>
        <div class="barra-acao">
            <a class="botao" href="mural_novo.php">+ Afixar novo recado</a>
        </div>
    <?php endif; ?>

    <?php if ($avisos === []): ?>
        <div class="alerta aviso">O mural está vazio por enquanto.</div>
    <?php else: ?>
        <div class="mural">
            <?php foreach ($avisos as $a): ?>
                <article class="recado">
                    <h3><?= e($a['titulo']) ?></h3>
                    <p><?= nl2br(e($a['texto'])) ?></p>
                    <p class="assinatura">
                        — <?= $a['autor'] ? 'Prof(a). ' . e($a['autor']) : 'Diretoria' ?>
                        <span class="data"><?= e(date('d/m/Y', strtotime($a['criado_em']))) ?></span>
                    </p>
                    <?php if ($admin): ?>
                        <div class="acoes-recado">
                            <a class="botao" href="mural_editar.php?id=<?= (int) $a['id'] ?>">Editar</a>
                        <form method="post" class="remover-recado">
                            <?= campo_csrf() ?>
                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                            <button class="botao perigo" type="submit">Remover</button>
                        </form>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
