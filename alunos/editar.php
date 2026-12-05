<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

exigir_aluno_ou_admin($raiz);

$pdo    = conectar();
$logado = aluno_logado();
$admin  = admin_logado();
$id     = (int) ($_GET['id'] ?? 0);

// Regra: a diretoria edita qualquer aluno; o aluno edita só o próprio cadastro.
if (!pode_gerenciar_aluno($id)) {
    mensagem('erro', 'Você só pode editar o seu próprio cadastro.');
    redirecionar('listar.php');
}

// 1. Busca o registro no banco (prepared statement)
$aluno = executar($pdo, 'SELECT id, nome, email, casa_id, ano, varinha, status FROM alunos WHERE id = :id', [
    ':id' => $id,
])->fetch();

if (!$aluno) {
    mensagem('erro', 'Cadastro não encontrado.');
    redirecionar('listar.php');
}

$casas   = listar_casas($pdo);
$erros   = [];
$valores = $aluno;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        // 2. Valida os novos dados
        $resultado = validar_aluno($pdo, $_POST, true, $id);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            // 3. Executa o UPDATE. A senha só é trocada se o campo foi preenchido.
            $sql = 'UPDATE alunos
                    SET nome = :nome, email = :email, casa_id = :casa_id,
                        ano = :ano, varinha = :varinha, status = :status'
                 . ($valores['senha'] !== '' ? ', senha_hash = :senha_hash' : '')
                 . ' WHERE id = :id';

            $params = [
                ':nome'     => $valores['nome'],
                ':email'    => $valores['email'],
                ':casa_id'  => $valores['casa_id'],
                ':ano'      => $valores['ano'],
                ':varinha'  => $valores['varinha'],
                ':status'   => $valores['status'],
                ':id'       => $id,
            ];
            if ($valores['senha'] !== '') {
                $params[':senha_hash'] = password_hash($valores['senha'], PASSWORD_DEFAULT);
            }

            executar($pdo, $sql, $params);

            // Se o aluno editou o próprio cadastro, mantém o nome e o e-mail da sessão atualizados
            if ($admin === null && $logado !== null && (int) $logado['id'] === $id) {
                $_SESSION['aluno']['nome']  = $valores['nome'];
                $_SESSION['aluno']['email'] = $valores['email'];
            }

            mensagem('sucesso', 'Cadastro atualizado com sucesso.');
            redirecionar('listar.php');
        }
    }
}

$titulo = $admin ? 'Editar aluno' : 'Editar cadastro';
$edicao = true;
$acao   = 'editar.php?id=' . $id;
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2><?= $admin ? 'Editar bruxo' : 'Editar meu cadastro' ?></h2>
    <?php require __DIR__ . '/formulario.php'; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
