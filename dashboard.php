<?php
declare(strict_types=1);

$raiz = '';
require_once __DIR__ . '/includes/funcoes.php';

exigir_admin($raiz);

$pdo = conectar();

// Filtro único: ano letivo (1 a 7). Zero = todos. Afeta os painéis de alunos.
$ano = (int) ($_GET['ano'] ?? 0);
if ($ano < 1 || $ano > 7) {
    $ano = 0;
}
$cond   = $ano ? 'a.ano = :ano' : '1 = 1';
$params = $ano ? [':ano' => $ano] : [];

function data_br(string $data): string
{
    return date('d/m/Y', strtotime($data));
}

// ---------- Placar (KPIs) ----------
$kpi = executar($pdo, "SELECT COUNT(*) AS total,
                              SUM(a.status = 'ativo')    AS ativos,
                              SUM(a.status = 'trancado') AS trancados,
                              SUM(a.status = 'formado')  AS formados
                       FROM alunos a WHERE $cond", $params)->fetch();

$geral = executar($pdo, 'SELECT (SELECT COUNT(*) FROM professores) AS professores,
                                (SELECT COUNT(*) FROM avisos WHERE criado_em >= NOW() - INTERVAL 7 DAY) AS avisos_semana,
                                (SELECT COUNT(*) FROM avisos WHERE urgente = 1) AS urgentes,
                                (SELECT COUNT(*) FROM avisos) AS avisos_total')->fetch();

// ---------- Taça das Casas ----------
$casas = executar($pdo, 'SELECT c.nome, c.cor, COALESCE(SUM(p.pontos), 0) AS total
                         FROM casas c LEFT JOIN pontos_casas p ON p.casa_id = c.id
                         GROUP BY c.id, c.nome, c.cor
                         ORDER BY total DESC')->fetchAll();
$maxPontos = max(1, max(array_map(fn($c) => (int) $c['total'], $casas)));

// ---------- Gringotes (últimos lançamentos) ----------
$pontos = executar($pdo, 'SELECT p.motivo, p.pontos, p.criado_em, c.nome AS casa, c.cor
                          FROM pontos_casas p INNER JOIN casas c ON c.id = p.casa_id
                          ORDER BY p.criado_em DESC LIMIT 6')->fetchAll();

// ---------- Censo do castelo ----------
$censo = executar($pdo, "SELECT c.nome, c.cor, COUNT(a.id) AS total
                         FROM casas c LEFT JOIN alunos a ON a.casa_id = c.id AND ($cond)
                         GROUP BY c.id, c.nome, c.cor
                         ORDER BY c.id", $params)->fetchAll();
$totalCenso = array_sum(array_map(fn($c) => (int) $c['total'], $censo));

// ---------- Varinhas ----------
$nucleos = executar($pdo, "SELECT a.varinha_nucleo AS nome, COUNT(*) AS total
                           FROM alunos a WHERE $cond
                           GROUP BY a.varinha_nucleo ORDER BY total DESC, nome LIMIT 5", $params)->fetchAll();
$madeiras = executar($pdo, "SELECT a.varinha_madeira AS nome, COUNT(*) AS total
                            FROM alunos a WHERE $cond
                            GROUP BY a.varinha_madeira ORDER BY total DESC, nome LIMIT 5", $params)->fetchAll();
$comprimentos = executar($pdo, "SELECT c.nome, c.cor, ROUND(AVG(a.varinha_comprimento), 1) AS media
                                FROM casas c LEFT JOIN alunos a ON a.casa_id = c.id AND ($cond)
                                GROUP BY c.id, c.nome, c.cor
                                ORDER BY c.id", $params)->fetchAll();

// ---------- Conselho dos Anciãos ----------
$docentes = executar($pdo, 'SELECT p.nome, p.anos_magisterio, d.nome AS disciplina, d.departamento
                            FROM professores p INNER JOIN disciplinas d ON d.id = p.disciplina_id
                            ORDER BY p.anos_magisterio DESC')->fetchAll();
$maxAnos = max(1, max(array_map(fn($d) => (int) $d['anos_magisterio'], $docentes)));

// ---------- Profeta Diário e Coruja Correio ----------
$manchetes = executar($pdo, 'SELECT av.titulo, av.texto, av.urgente, av.criado_em, p.nome AS autor
                             FROM avisos av LEFT JOIN professores p ON p.id = av.professor_id
                             ORDER BY av.criado_em DESC LIMIT 5')->fetchAll();
$corujas = executar($pdo, 'SELECT av.titulo, av.texto, av.criado_em, p.nome AS autor
                           FROM avisos av LEFT JOIN professores p ON p.id = av.professor_id
                           WHERE av.urgente = 1
                           ORDER BY av.criado_em DESC LIMIT 5')->fetchAll();

// ---------- Penseira (últimos 6 meses) ----------
$inicio = (new DateTimeImmutable('first day of this month'))->modify('-5 months');
$linha = [];
for ($i = 0; $i < 6; $i++) {
    $linha[$inicio->modify("+$i months")->format('Y-m')] = ['alunos' => 0, 'avisos' => 0];
}
$inicioSql = $inicio->format('Y-m-d');
foreach (executar($pdo, "SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes, COUNT(*) AS total
                         FROM alunos WHERE criado_em >= :inicio GROUP BY mes", [':inicio' => $inicioSql])->fetchAll() as $r) {
    if (isset($linha[$r['mes']])) {
        $linha[$r['mes']]['alunos'] = (int) $r['total'];
    }
}
foreach (executar($pdo, "SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes, COUNT(*) AS total
                         FROM avisos WHERE criado_em >= :inicio GROUP BY mes", [':inicio' => $inicioSql])->fetchAll() as $r) {
    if (isset($linha[$r['mes']])) {
        $linha[$r['mes']]['avisos'] = (int) $r['total'];
    }
}
$maxLinha = 1;
foreach ($linha as $v) {
    $maxLinha = max($maxLinha, $v['alunos'], $v['avisos']);
}
$nomesMeses = ['', 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];

// ---------- Dementadores ----------
$trancados = executar($pdo, "SELECT a.nome, a.ano, c.nome AS casa
                             FROM alunos a INNER JOIN casas c ON c.id = a.casa_id
                             WHERE a.status = 'trancado' AND ($cond)
                             ORDER BY a.nome", $params)->fetchAll();
$silenciosos = executar($pdo, 'SELECT p.nome, MAX(av.criado_em) AS ultimo
                               FROM professores p LEFT JOIN avisos av ON av.professor_id = p.id
                               GROUP BY p.id, p.nome
                               HAVING ultimo IS NULL OR ultimo < NOW() - INTERVAL 14 DAY
                               ORDER BY ultimo')->fetchAll();

$titulo = 'Dashboard';
$css_extra = ['dashboard.css'];
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="boas-vindas dash-topo">
    <h1>Painel da diretoria</h1>
    <form method="get" class="dash-filtro">
        <label for="ano">Ano letivo</label>
        <select name="ano" id="ano">
            <option value="0">Todos os anos</option>
            <?php for ($i = 1; $i <= 7; $i++): ?>
                <option value="<?= $i ?>" <?= $ano === $i ? 'selected' : '' ?>><?= $i ?>º ano</option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="botao">Aplicar</button>
    </form>
</section>

<!-- Placar -->
<section class="dash-placar">
    <div class="kpi"><span class="kpi-valor"><?= (int) ($kpi['total'] ?? 0) ?></span><span class="kpi-rotulo">Bruxos matriculados</span></div>
    <div class="kpi"><span class="kpi-valor"><?= (int) ($kpi['ativos'] ?? 0) ?></span><span class="kpi-rotulo">Ativos</span></div>
    <div class="kpi"><span class="kpi-valor"><?= (int) ($geral['professores'] ?? 0) ?></span><span class="kpi-rotulo">Professores</span></div>
    <div class="kpi"><span class="kpi-valor"><?= (int) ($geral['avisos_semana'] ?? 0) ?></span><span class="kpi-rotulo">Recados esta semana</span></div>
    <div class="kpi alerta-kpi"><span class="kpi-valor"><?= (int) ($geral['urgentes'] ?? 0) ?></span><span class="kpi-rotulo">Corujas urgentes</span></div>
</section>

<div class="grade-dash">

    <!-- Taça das Casas -->
    <article class="painel l6">
        <h2>Taça das Casas</h2>
        <p class="fonte">Fonte: tabela <code>pontos_casas</code>, somada por casa (total de todos os lançamentos)</p>
        <ol class="ranking">
            <?php foreach ($casas as $i => $c): $total = (int) $c['total']; ?>
                <li>
                    <span class="posicao"><?= $i + 1 ?>º</span>
                    <span class="nome-casa"><span class="bolinha" style="background: <?= e($c['cor']) ?>"></span><?= e($c['nome']) ?></span>
                    <span class="barra"><span style="width: <?= max(0, $total) / $maxPontos * 100 ?>%; background: <?= e($c['cor']) ?>"></span></span>
                    <span class="valor"><?= $total ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php $lider = $casas[0]; ?>
        <div class="rodape-card">
            <span>Liderança</span>
            <strong><span class="bolinha" style="background: <?= e($lider['cor']) ?>"></span><?= e($lider['nome']) ?></strong>
            <span><?= (int) $lider['total'] ?> pontos</span>
        </div>
    </article>

    <!-- Gringotes -->
    <article class="painel l6">
        <h2>Gringotes: últimos lançamentos</h2>
        <p class="fonte">Fonte: tabela <code>pontos_casas</code>, 6 lançamentos mais recentes</p>
        <ul class="lista-pontos">
            <?php foreach ($pontos as $p): ?>
                <li>
                    <span class="pontos-valor <?= (int) $p['pontos'] < 0 ? 'negativo' : '' ?>"><?= (int) $p['pontos'] > 0 ? '+' : '' ?><?= (int) $p['pontos'] ?></span>
                    <span class="pontos-motivo"><?= e($p['motivo']) ?></span>
                    <span class="pontos-casa"><span class="bolinha" style="background: <?= e($p['cor']) ?>"></span><?= e($p['casa']) ?></span>
                    <small><?= data_br($p['criado_em']) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </article>

    <!-- Censo do castelo -->
    <article class="painel l6">
        <h2>Censo do castelo</h2>
        <p class="fonte">Fonte: tabela <code>alunos</code> (casa e status), contada pelo filtro de ano</p>
        <div class="censo">
            <svg viewBox="0 0 120 120" role="img" aria-label="Alunos por casa">
                <?php
                $raio = 40;
                $circ = 2 * M_PI * $raio;
                $acum = 0.0;
                ?>
                <circle cx="60" cy="60" r="<?= $raio ?>" fill="none" stroke="#2a2330" stroke-width="18"/>
                <?php foreach ($censo as $c):
                    $parte = $totalCenso > 0 ? (int) $c['total'] / $totalCenso : 0;
                    $len = $parte * $circ;
                    if ($len <= 0) { continue; }
                ?>
                    <circle cx="60" cy="60" r="<?= $raio ?>" fill="none" stroke="<?= e($c['cor']) ?>" stroke-width="18"
                            stroke-dasharray="<?= round($len, 2) ?> <?= round($circ, 2) ?>"
                            stroke-dashoffset="<?= round(-$acum, 2) ?>"
                            transform="rotate(-90 60 60)"/>
                    <?php $acum += $len; ?>
                <?php endforeach; ?>
                <text x="60" y="58" text-anchor="middle" class="rosca-total"><?= $totalCenso ?></text>
                <text x="60" y="74" text-anchor="middle" class="rosca-rotulo">bruxos</text>
            </svg>
            <ul class="legenda">
                <?php foreach ($censo as $c): ?>
                    <li><span class="bolinha" style="background: <?= e($c['cor']) ?>"></span><?= e($c['nome']) ?> <strong><?= (int) $c['total'] ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="rodape-card rodape-status">
            <div><span>Ativos</span><strong><?= (int) ($kpi['ativos'] ?? 0) ?></strong></div>
            <div><span>Trancados</span><strong><?= (int) ($kpi['trancados'] ?? 0) ?></strong></div>
            <div><span>Formados</span><strong><?= (int) ($kpi['formados'] ?? 0) ?></strong></div>
        </div>
    </article>

    <!-- Conselho dos Anciãos -->
    <article class="painel l6">
        <h2>Conselho dos Anciãos</h2>
        <p class="fonte">Fonte: tabela <code>professores</code> (anos de magistério) com <code>disciplinas</code></p>
        <ol class="ranking docentes">
            <?php foreach ($docentes as $d): $anos = (int) $d['anos_magisterio']; ?>
                <li>
                    <span class="nome-casa"><?= e($d['nome']) ?> <small><?= e($d['disciplina']) ?></small></span>
                    <span class="barra"><span style="width: <?= $anos / $maxAnos * 100 ?>%"></span></span>
                    <span class="valor"><?= $anos ?> anos</span>
                </li>
            <?php endforeach; ?>
        </ol>
    </article>

    <!-- Profeta Diário -->
    <article class="painel l6">
        <h2>Profeta Diário</h2>
        <p class="fonte">Fonte: tabela <code>avisos</code>, 5 mais recentes, com autor de <code>professores</code></p>
        <?php foreach ($manchetes as $m): ?>
            <div class="manchete <?= (int) $m['urgente'] ? 'urgente' : '' ?>">
                <h3><?= e($m['titulo']) ?></h3>
                <p><?= e($m['texto']) ?></p>
                <small><?= e($m['autor'] ?? 'Diretoria') ?> · <?= data_br($m['criado_em']) ?></small>
            </div>
        <?php endforeach; ?>
    </article>

    <!-- Coruja Correio -->
    <article class="painel l6">
        <h2>Coruja Correio <small>(urgentes)</small></h2>
        <p class="fonte">Fonte: tabela <code>avisos</code> onde <code>urgente = 1</code></p>
        <?php if (!$corujas): ?>
            <p class="vazio">Nenhuma coruja urgente no momento.</p>
        <?php endif; ?>
        <?php foreach ($corujas as $m): ?>
            <div class="coruja">
                <strong><?= e($m['titulo']) ?></strong>
                <span><?= e($m['texto']) ?></span>
                <small><?= e($m['autor'] ?? 'Diretoria') ?> · <?= data_br($m['criado_em']) ?></small>
            </div>
        <?php endforeach; ?>
        <div class="rodape-card">
            <span>Urgentes</span>
            <strong><?= (int) ($geral['urgentes'] ?? 0) ?></strong>
            <span>de <?= (int) ($geral['avisos_total'] ?? 0) ?> recados</span>
        </div>
    </article>

    <!-- Penseira -->
    <article class="painel l12">
        <h2>Penseira <small>matrículas e recados, últimos 6 meses</small></h2>
        <p class="fonte">Fonte: datas de cadastro (<code>alunos.criado_em</code> e <code>avisos.criado_em</code>), agrupadas por mês</p>
        <div class="penseira">
            <?php foreach ($linha as $mes => $v):
                [$ano_mes, $mm] = [substr($mes, 0, 4), (int) substr($mes, 5, 2)];
            ?>
                <div class="mes">
                    <div class="colunas">
                        <span class="col alunos" style="height: <?= $v['alunos'] / $maxLinha * 100 ?>%" title="<?= $v['alunos'] ?> matrículas"></span>
                        <span class="col avisos" style="height: <?= $v['avisos'] / $maxLinha * 100 ?>%" title="<?= $v['avisos'] ?> recados"></span>
                    </div>
                    <span class="rotulo-mes"><?= $nomesMeses[$mm] ?>/<?= e($ano_mes) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="legenda-penseira"><span class="bolinha" style="background: #ecb939"></span>matrículas <span class="bolinha" style="background: #8c1420"></span>recados</p>
    </article>

    <!-- Dementadores -->
    <article class="painel l6">
        <h2>Dementadores <small>(alertas)</small></h2>
        <p class="fonte">Fonte: <code>alunos</code> com status "trancado" e <code>professores</code> sem recado nos últimos 14 dias</p>
        <h4>Bruxos trancados</h4>
        <?php if (!$trancados): ?>
            <p class="vazio">Ninguém trancado neste filtro.</p>
        <?php else: ?>
            <ul class="lista-alerta">
                <?php foreach ($trancados as $t): ?>
                    <li><?= e($t['nome']) ?> <small><?= e($t['casa']) ?>, <?= (int) $t['ano'] ?>º ano</small></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <h4>Professores sem recado há mais de 14 dias</h4>
        <?php if (!$silenciosos): ?>
            <p class="vazio">Todos os professores escreveram recentemente.</p>
        <?php else: ?>
            <ul class="lista-alerta">
                <?php foreach ($silenciosos as $s): ?>
                    <li><?= e($s['nome']) ?> <small><?= $s['ultimo'] ? 'último: ' . data_br($s['ultimo']) : 'nunca escreveu' ?></small></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>

    <!-- Varinhas -->
    <article class="painel l6">
        <h2>Varinhas</h2>
        <p class="fonte">Fonte: colunas geradas <code>alunos.varinha_madeira</code>, <code>varinha_nucleo</code> e <code>varinha_comprimento</code>, a partir do texto da varinha</p>
        <div class="varinhas">
            <div>
                <h4>Núcleos mais comuns</h4>
                <ol class="lista-simples">
                    <?php foreach ($nucleos as $n): ?>
                        <li><?= e($n['nome'] ?? '—') ?> <strong><?= (int) $n['total'] ?></strong></li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <div>
                <h4>Madeiras mais comuns</h4>
                <ol class="lista-simples">
                    <?php foreach ($madeiras as $m): ?>
                        <li><?= e($m['nome'] ?? '—') ?> <strong><?= (int) $m['total'] ?></strong></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <h4>Comprimento médio por casa</h4>
        <ul class="lista-comprimento">
            <?php foreach ($comprimentos as $c): ?>
                <li>
                    <span class="nome-casa"><span class="bolinha" style="background: <?= e($c['cor']) ?>"></span><?= e($c['nome']) ?></span>
                    <strong><?= $c['media'] !== null ? e($c['media']) . ' cm' : '—' ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </article>

</div>
<?php require __DIR__ . '/includes/rodape.php'; ?>
