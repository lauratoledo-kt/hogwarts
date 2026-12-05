<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

$pdo     = conectar();
$logado  = aluno_logado();
$casas   = listar_casas($pdo);

// ---- Parâmetros da tela (todos validados em seguida) ----
$por_pagina = 10;
$q          = trim((string) ($_GET['q'] ?? ''));
$casa       = (string) ($_GET['casa'] ?? '');
$status     = (string) ($_GET['status'] ?? '');
$ordem      = (string) ($_GET['ordem'] ?? 'nome_asc');
$pagina     = max(1, (int) ($_GET['pagina'] ?? 1));

// Lista fechada de ordenações: o valor da URL nunca vai direto para o SQL.
$ordenacoes = [
    'nome_asc'  => ['rotulo' => 'Nome (A-Z)',      'sql' => 'a.nome ASC'],
    'nome_desc' => ['rotulo' => 'Nome (Z-A)',      'sql' => 'a.nome DESC'],
    'antigo'    => ['rotulo' => 'Mais antigo',     'sql' => 'a.criado_em ASC, a.id ASC'],
    'recente'   => ['rotulo' => 'Mais recente',    'sql' => 'a.criado_em DESC, a.id DESC'],
];
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'nome_asc';
}

// ---- Filtros com prepared statements ----
$condicoes = [];
$params    = [];

if ($q !== '') {
    // Placeholders distintos: com prepared statements nativos o mesmo nome não pode repetir
    $condicoes[]   = '(a.nome LIKE :q_nome OR a.email LIKE :q_email)';
    $params[':q_nome']  = '%' . escapar_like($q) . '%';
    $params[':q_email'] = '%' . escapar_like($q) . '%';
}
if (ctype_digit($casa)) {
    $condicoes[] = 'a.casa_id = :casa';
    $params[':casa'] = (int) $casa;
}
if (isset(STATUS_ALUNO[$status])) {
    $condicoes[] = 'a.status = :status';
    $params[':status'] = $status;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// ---- Paginação: total, página válida e OFFSET ----
$total       = (int) executar($pdo, "SELECT COUNT(*) FROM alunos a {$where}", $params)->fetchColumn();
$total_pag   = max(1, (int) ceil($total / $por_pagina));
$pagina      = min($pagina, $total_pag);
$deslocamento = ($pagina - 1) * $por_pagina;

$sql = "SELECT a.id, a.nome, a.email, a.ano, a.varinha, a.status, a.criado_em,
               c.nome AS casa, c.cor AS casa_cor
        FROM alunos a
        INNER JOIN casas c ON c.id = a.casa_id
        {$where}
        ORDER BY {$ordenacoes[$ordem]['sql']}
        LIMIT :limite OFFSET :deslocamento";

$alunos = executar($pdo, $sql, $params + [
    ':limite'       => $por_pagina,
    ':deslocamento' => $deslocamento,
])->fetchAll();

$titulo = 'Bruxos matriculados';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Bruxos matriculados</h2>

    <?php if (admin_logado()): ?>
        <div style="margin-bottom:14px">
            <a class="botao" href="cadastrar.php">+ Adicionar aluno</a>
        </div>
    <?php endif; ?>

    <form method="get" class="filtros">
        <label>Pesquisar por nome ou e-mail
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Ex.: Harr">
        </label>
        <label>Casa
            <select name="casa">
                <option value="">Todas</option>
                <?php foreach ($casas as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $casa === (string) $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Situação
            <select name="status">
                <option value="">Todas</option>
                <?php foreach (STATUS_ALUNO as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= $status === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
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

    <p class="resumo"><?= $total ?> bruxo(s) encontrado(s).</p>

    <?php if ($alunos === []): ?>
        <div class="alerta aviso">Nenhum bruxo encontrado com esses critérios.</div>
    <?php else: ?>
        <div class="tabela-wrap">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Casa</th>
                        <th>Ano</th>
                        <th>Varinha</th>
                        <th>Situação</th>
                        <th>Matriculado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($alunos as $a): ?>
                    <tr>
                        <td><?= e($a['nome']) ?></td>
                        <td><span class="badge" style="background: <?= e($a['casa_cor']) ?>"><?= e($a['casa']) ?></span></td>
                        <td><?= (int) $a['ano'] ?>º ano</td>
                        <td><?= e($a['varinha']) ?></td>
                        <td><?= e(STATUS_ALUNO[$a['status']]) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($a['criado_em']))) ?></td>
                        <td class="acoes">
                            <?php if (pode_gerenciar_aluno((int) $a['id'])): ?>
                                <a href="editar.php?id=<?= (int) $a['id'] ?>">Editar</a>
                                <a href="excluir.php?id=<?= (int) $a['id'] ?>">Excluir</a>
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

    <?php if (!admin_logado() && !$logado): ?>
        <p class="ajuda">Entre na sua conta para editar ou excluir o seu próprio cadastro.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
