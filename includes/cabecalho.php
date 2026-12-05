<?php
// Espera as variáveis: $titulo (string) e $raiz (caminho até a pasta raiz do projeto).
$aluno = aluno_logado();
$admin = admin_logado();
$msg   = ler_mensagem();
$mostrar_voltar = basename($_SERVER['SCRIPT_NAME']) !== 'index.php';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Hogwarts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Cinzel:wght@400;700&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($raiz) ?>css/estilo.css">
    <link rel="stylesheet" href="<?= e($raiz) ?>css/cenario.css?v=20261129">
<?php foreach (($css_extra ?? []) as $arquivo): ?>
    <link rel="stylesheet" href="<?= e($raiz) ?>css/<?= e($arquivo) ?>">
<?php endforeach; ?>
</head>
<body class="<?= trim(($aluno ? 'logado ' : '') . (!empty($pagina_video) ? 'com-video ' : '') . (!empty($pagina_pergaminho) ? 'pagina-pergaminho' : '')) ?>">
<?php if ($mostrar_voltar): // velas em todas as páginas, menos na inicial ?>
<div class="varinha varinha-esq" aria-hidden="true"><div class="cabo"></div><div class="brilho"></div></div>
<div class="varinha varinha-dir" aria-hidden="true"><div class="cabo"></div><div class="brilho"></div></div>
<?php endif; ?>
<header class="topo">
    <a class="logo" href="<?= e($raiz) ?>index.php">Hogwarts</a>
    <nav class="menu">
        <a href="<?= e($raiz) ?>index.php">Início</a>
        <a href="<?= e($raiz) ?>instituicao.php">A Universidade</a>
        <a href="<?= e($raiz) ?>alunos/listar.php">Bruxos</a>
        <a href="<?= e($raiz) ?>professores/listar.php">Professores</a>
        <a href="<?= e($raiz) ?>mural.php">Mural</a>
        <a href="<?= e($raiz) ?>chapeu.php">Chapéu Seletor</a>
        <?php if ($aluno): ?>
            <a href="<?= e($raiz) ?>alunos/editar.php?id=<?= (int) $aluno['id'] ?>">Meu perfil</a>
            <a href="<?= e($raiz) ?>auth/logout.php">Sair (<?= e($aluno['nome']) ?>)</a>
        <?php else: ?>
            <a href="<?= e($raiz) ?>auth/login.php">Entrar</a>
            <a href="<?= e($raiz) ?>alunos/cadastrar.php">Matricular-se</a>
        <?php endif; ?>
        <?php if ($admin): ?>
            <a href="<?= e($raiz) ?>dashboard.php">Dashboard</a>
            <a href="<?= e($raiz) ?>pontos.php">Pontos</a>
            <a href="<?= e($raiz) ?>auth/admin_logout.php">Sair da diretoria</a>
        <?php else: ?>
            <a href="<?= e($raiz) ?>auth/admin_login.php">Diretoria</a>
        <?php endif; ?>
    </nav>
</header>
<main class="conteudo">
<?php if ($mostrar_voltar): ?>
    <div class="barra-voltar">
        <a class="botao secundario" href="<?= e($raiz) ?>index.php"
           onclick="if (history.length > 1) { history.back(); return false; }">← Voltar</a>
    </div>
<?php endif; ?>
<?php if ($msg): ?>
    <div class="alerta <?= e($msg['tipo']) ?>"><?= e($msg['texto']) ?></div>
<?php endif; ?>
