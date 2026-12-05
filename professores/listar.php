<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

$pdo         = conectar();
$disciplinas = listar_disciplinas($pdo);

// ---- Parâmetros da tela ----
$por_pagina = 8;
$q          = trim((string) ($_GET['q'] ?? ''));
$disciplina = (string) ($_GET['disciplina'] ?? '');
$ordem      = (string) ($_GET['ordem'] ?? 'nome_asc');
$pagina     = max(1, (int) ($_GET['pagina'] ?? 1));

$ordenacoes = [
    'nome_asc'  => ['rotulo' => 'Nome (A-Z)',   'sql' => 'p.nome ASC'],
    'nome_desc' => ['rotulo' => 'Nome (Z-A)',   'sql' => 'p.nome DESC'],
    'antigo'    => ['rotulo' => 'Mais antigo',  'sql' => 'p.criado_em ASC, p.id ASC'],
    'recente'   => ['rotulo' => 'Mais recente', 'sql' => 'p.criado_em DESC, p.id DESC'],
];
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'nome_asc';
}

// ---- Filtros com prepared statements ----
$condicoes = [];
$params    = [];

if ($q !== '') {
    // LIKE: não precisa digitar o nome ou e-mail completo
    // Placeholders distintos: com prepared statements nativos o mesmo nome não pode repetir
    $condicoes[]        = '(p.nome LIKE :q_nome OR p.email LIKE :q_email)';
    $params[':q_nome']  = '%' . escapar_like($q) . '%';
    $params[':q_email'] = '%' . escapar_like($q) . '%';
}
if (ctype_digit($disciplina)) {
    $condicoes[]          = 'p.disciplina_id = :disciplina';
    $params[':disciplina'] = (int) $disciplina;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// ---- Paginação com LIMIT e OFFSET ----
$total        = (int) executar($pdo, "SELECT COUNT(*) FROM professores p {$where}", $params)->fetchColumn();
$total_pag    = max(1, (int) ceil($total / $por_pagina));
$pagina       = min($pagina, $total_pag);
$deslocamento = ($pagina - 1) * $por_pagina;

$sql = "SELECT p.id, p.nome, p.email, p.anos_magisterio, p.criado_em,
               d.nome AS disciplina, d.departamento
        FROM professores p
        INNER JOIN disciplinas d ON d.id = p.disciplina_id
        {$where}
        ORDER BY {$ordenacoes[$ordem]['sql']}
        LIMIT :limite OFFSET :deslocamento";

$professores = executar($pdo, $sql, $params + [
    ':limite'       => $por_pagina,
    ':deslocamento' => $deslocamento,
])->fetchAll();

$titulo = 'Corpo docente';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Corpo docente</h2>

    <?php if (admin_logado()): ?>
        <div style="margin-bottom:14px">
            <a class="botao" href="cadastrar.php">+ Contratar professor</a>
        </div>
    <?php else: ?>
        <p class="ajuda" style="margin-bottom:14px">Para contratar, editar ou excluir professores, <a href="../auth/admin_login.php">entre como diretoria</a>.</p>
    <?php endif; ?>

    <form method="get" class="filtros">
        <label>Pesquisar por nome ou e-mail
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Ex.: ofel">
        </label>
        <label>Disciplina
            <select name="disciplina">
                <option value="">Todas</option>
                <?php foreach ($disciplinas as $d): ?>
                    <option value="<?= (int) $d['id'] ?>" <?= $disciplina === (string) $d['id'] ? 'selected' : '' ?>>
                        <?= e($d['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Ordenar por
            <select name="ordem">
                <?php foreach ($ordenacoes as $valor => $opcao): ?>
                    <option value="<?= e($valor) ?>" <?= $ordem === $valor ? 'selected' : '' ?>><?= e($opcao['rotulo']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="botao" type="submit">Filtrar</button>
        <a class="botao secundario" href="listar.php">Limpar</a>
    </form>

    <p class="resumo"><?= $total ?> professor(es) encontrado(s).</p>

    <?php if ($professores === []): ?>
        <div class="alerta aviso">Nenhum professor encontrado com esses critérios.</div>
    <?php else: ?>
        <div class="tabela-wrap">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Disciplina</th>
                        <th>Departamento</th>
                        <th>Anos de magistério</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($professores as $p): ?>
                    <tr>
                        <td><?= e($p['nome']) ?></td>
                        <td><?= e($p['email']) ?></td>
                        <td><?= e($p['disciplina']) ?></td>
                        <td><?= e($p['departamento']) ?></td>
                        <td><?= (int) $p['anos_magisterio'] ?></td>
                        <td class="acoes">
                            <?php if (admin_logado()): ?>
                                <a href="editar.php?id=<?= (int) $p['id'] ?>">Editar</a>
                                <a href="excluir.php?id=<?= (int) $p['id'] ?>">Excluir</a>
                            <?php else: ?>
                                <span class="ajuda">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= paginacao($pagina, $total_pag) ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
