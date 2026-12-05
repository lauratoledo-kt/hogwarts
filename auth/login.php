<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

if (aluno_logado() !== null) {
    redirecionar('../painel.php');
}

$pdo   = conectar();
$erro  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $senha = (string) ($_POST['senha'] ?? '');

    if (!csrf_valido()) {
        $erro = 'Sua sessão expirou. Tente entrar novamente.';
    } elseif ($email === '' || $senha === '') {
        $erro = 'Informe o e-mail e a senha.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 120) {
        $erro = 'Informe um e-mail válido.';
    } else {
        $aluno = executar($pdo, 'SELECT id, nome, email, senha_hash FROM alunos WHERE email = :email', [
            ':email' => $email,
        ])->fetch();

        if ($aluno && password_verify($senha, $aluno['senha_hash'])) {
            // Só uma sessão por vez: entrar como aluno encerra o acesso da diretoria
            unset($_SESSION['admin']);
            session_regenerate_id(true);
            $_SESSION['aluno'] = [
                'id'    => (int) $aluno['id'],
                'nome'  => $aluno['nome'],
                'email' => $aluno['email'],
            ];
            mensagem('sucesso', 'Bem-vindo à Universidade, ' . $aluno['nome'] . '!');
            // Antes da tela principal, passa pela animação do Quadribol
            redirecionar('../auth/animacao.php');
        }

        // Mensagem genérica: não revela se o e-mail existe ou não.
        $erro = 'E-mail ou senha incorretos.';
    }
}

$titulo = 'Entrar';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Entrar na Universidade</h2>

    <?php if ($erro): ?>
        <div class="alerta erro"><?= e($erro) ?></div>
    <?php endif; ?>

    <form method="post" class="formulario" novalidate>
        <?= campo_csrf() ?>
        <label>E-mail
            <input type="email" name="email" value="<?= e($email) ?>" maxlength="120" autofocus>
        </label>
        <label>Senha
            <input type="password" name="senha" maxlength="255">
        </label>
        <button class="botao" type="submit">Entrar</button>
    </form>

    <p style="margin-top:18px">Ainda não tem matrícula? <a href="../alunos/cadastrar.php">Matricule-se aqui</a>.</p>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
