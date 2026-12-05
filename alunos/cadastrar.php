<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

$pdo    = conectar();
$casas  = listar_casas($pdo);
$erros  = [];
$valores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        $resultado = validar_aluno($pdo, $_POST, false);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            executar($pdo, 'INSERT INTO alunos (nome, email, senha_hash, casa_id, ano, varinha, status)
                            VALUES (:nome, :email, :senha_hash, :casa_id, :ano, :varinha, :status)', [
                ':nome'       => $valores['nome'],
                ':email'      => $valores['email'],
                ':senha_hash' => password_hash($valores['senha'], PASSWORD_DEFAULT),
                ':casa_id'    => $valores['casa_id'],
                ':ano'        => $valores['ano'],
                ':varinha'    => $valores['varinha'],
                ':status'     => 'ativo',
            ]);

            // A diretoria adiciona alunos pela listagem; o próprio aluno se matricula e depois entra
            if (admin_logado() !== null) {
                mensagem('sucesso', 'Aluno ' . $valores['nome'] . ' matriculado com sucesso.');
                redirecionar('../alunos/listar.php');
            }
            mensagem('sucesso', 'Matrícula realizada! Agora você pode entrar com seu e-mail e senha.');
            redirecionar('../auth/login.php');
        }
    }
}

$titulo = 'Matricular-se';
$edicao = false;            // formulário em modo cadastro (mostra campos de senha novos)
$acao   = 'cadastrar.php';  // destino do POST do formulário
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Matrícula de novo bruxo</h2>
    <p>Preencha a ficha abaixo para entrar em uma das quatro casas de Hogwarts. O Chapéu Seletor fará o resto.</p>

    <?php require __DIR__ . '/formulario.php'; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
