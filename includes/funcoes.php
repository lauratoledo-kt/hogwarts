<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexao.php';

/** Escapa qualquer valor antes de exibi-lo no HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Guarda uma mensagem para ser exibida na próxima página. */
function mensagem(string $tipo, string $texto): void
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function ler_mensagem(): ?array
{
    $msg = $_SESSION['mensagem'] ?? null;
    unset($_SESSION['mensagem']);
    return $msg;
}

function redirecionar(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}

/** Token CSRF: protege os formulários contra envios feitos por outros sites. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valido(): bool
{
    $enviado = $_POST['csrf'] ?? '';
    return is_string($enviado) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $enviado);
}

/** Aluno logado (ou null). */
function aluno_logado(): ?array
{
    return $_SESSION['aluno'] ?? null;
}

function exigir_login(string $raiz): void
{
    if (aluno_logado() === null) {
        mensagem('aviso', 'Faça login como aluno para acessar esta página.');
        redirecionar($raiz . 'auth/login.php');
    }
}

/** Administrador (diretoria) logado, ou null. Sessão separada da do aluno. */
function admin_logado(): ?array
{
    return $_SESSION['admin'] ?? null;
}

/** Bloqueia a página se não houver administrador logado. Deve ser chamada antes de qualquer saída HTML. */
function exigir_admin(string $raiz): void
{
    if (admin_logado() === null) {
        mensagem('aviso', 'Esta área é restrita à diretoria. Entre como administrador.');
        redirecionar($raiz . 'auth/admin_login.php');
    }
}

/** Entrada para páginas de alunos: aceita o aluno logado ou a diretoria. */
function exigir_aluno_ou_admin(string $raiz): void
{
    if (aluno_logado() === null && admin_logado() === null) {
        mensagem('aviso', 'Faça login para acessar esta página.');
        redirecionar($raiz . 'auth/login.php');
    }
}

/** A diretoria pode gerenciar qualquer aluno; o aluno só o próprio cadastro. */
function pode_gerenciar_aluno(int $id): bool
{
    if (admin_logado() !== null) {
        return true;
    }
    $logado = aluno_logado();
    return $logado !== null && (int) $logado['id'] === $id;
}

/**
 * Executa uma consulta preparada.
 * Todos os valores externos entram como parâmetros (:nome), nunca concatenados no SQL.
 */
function executar(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    foreach ($params as $chave => $valor) {
        $stmt->bindValue($chave, $valor, is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt;
}

/**
 * Escapa os curingas do LIKE (% e _) e a própria barra invertida,
 * para que o termo pesquisado seja tratado como texto comum.
 * O MySQL usa a barra invertida como escape padrão do LIKE.
 */
function escapar_like(string $texto): string
{
    return addcslashes($texto, '%_\\');
}

function listar_casas(PDO $pdo): array
{
    return executar($pdo, 'SELECT id, nome, cor, animal, fundador FROM casas ORDER BY nome')->fetchAll();
}

function listar_disciplinas(PDO $pdo): array
{
    return executar($pdo, 'SELECT id, nome, departamento FROM disciplinas ORDER BY nome')->fetchAll();
}

/** Monta a query string atual trocando somente os parâmetros informados (preserva busca, filtros e ordenação). */
function url_com(array $alteracoes): string
{
    $params = array_merge($_GET, $alteracoes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($params);
}

/** Gera os links de paginação. */
function paginacao(int $pagina, int $total_paginas): string
{
    if ($total_paginas <= 1) {
        return '';
    }

    $html = '<nav class="paginacao" aria-label="Paginação">';
    if ($pagina > 1) {
        $html .= '<a href="' . e(url_com(['pagina' => $pagina - 1])) . '">« Anterior</a>';
    }
    for ($i = 1; $i <= $total_paginas; $i++) {
        $classe = $i === $pagina ? ' class="atual"' : '';
        $html .= '<a href="' . e(url_com(['pagina' => $i])) . '"' . $classe . '>' . $i . '</a>';
    }
    if ($pagina < $total_paginas) {
        $html .= '<a href="' . e(url_com(['pagina' => $pagina + 1])) . '">Próxima »</a>';
    }
    return $html . '</nav>';
}
