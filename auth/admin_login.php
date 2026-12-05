<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

if (admin_logado() !== null) {
    redirecionar('../professores/listar.php');
}

$pdo   = conectar();
$erro  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(texto_limpo($_POST, 'email'));
    $senha = senha_bruta($_POST, 'senha');

    if (!csrf_valido()) {
        $erro = 'Sua sessão expirou. Tente entrar novamente.';
    } elseif ($email === '' || $senha === '') {
        $erro = 'Informe o e-mail e a senha.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 120) {
        $erro = 'Informe um e-mail válido.';
    } else {
        $admin = executar($pdo, 'SELECT id, nome, email, senha_hash FROM administradores WHERE email = :email', [
            ':email' => $email,
        ])->fetch();

        if ($admin && password_verify($senha, $admin['senha_hash'])) {
            // Só uma sessão por vez: entrar como diretoria encerra o acesso de aluno
            unset($_SESSION['aluno']);
            session_regenerate_id(true);
            $_SESSION['admin'] = [
                'id'    => (int) $admin['id'],
                'nome'  => $admin['nome'],
                'email' => $admin['email'],
            ];
            mensagem('sucesso', 'Bem-vindo à diretoria, ' . $admin['nome'] . '.');
            redirecionar('../professores/listar.php');
        }

        // Mensagem genérica: não revela se o e-mail existe.
        $erro = 'E-mail ou senha incorretos.';
    }
}

$titulo = 'Área da diretoria';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Acesso da diretoria</h2>
    <p>Somente administradores podem contratar, editar e excluir professores.</p>

    <?php if ($erro): ?>
        <div class="alerta erro"><?= e($erro) ?></div>
    <?php endif; ?>

    <form method="post" class="formulario" novalidate>
        <?= campo_csrf() ?>
        <label>E-mail
            <input type="email" name="email" maxlength="120" value="<?= e($email) ?>" autofocus>
        </label>
        <label>Senha
            <input type="password" name="senha" maxlength="255">
        </label>
        <button class="botao" type="submit">Entrar na diretoria</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
