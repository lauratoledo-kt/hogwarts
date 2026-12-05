<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

exigir_admin($raiz); // editar professor é restrito à diretoria

$pdo = conectar();
$id  = (int) ($_GET['id'] ?? 0);

// 1. Identifica e busca o registro pelo ID
$professor = executar($pdo, 'SELECT id, nome, email, disciplina_id, anos_magisterio FROM professores WHERE id = :id', [
    ':id' => $id,
])->fetch();

if (!$professor) {
    mensagem('erro', 'Professor não encontrado.');
    redirecionar('listar.php');
}

$disciplinas = listar_disciplinas($pdo);
$erros       = [];
$valores     = $professor; // preenche o formulário com os dados atuais

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        // 2. Valida os novos dados
        $resultado = validar_professor($pdo, $_POST, $id);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            // 3. UPDATE com prepared statement
            executar($pdo, 'UPDATE professores
                            SET nome = :nome, email = :email, disciplina_id = :disciplina_id,
                                anos_magisterio = :anos_magisterio
                            WHERE id = :id', [
                ':nome'            => $valores['nome'],
                ':email'           => $valores['email'],
                ':disciplina_id'   => $valores['disciplina_id'],
                ':anos_magisterio' => $valores['anos_magisterio'],
                ':id'              => $id,
            ]);

            mensagem('sucesso', 'Dados do professor atualizados.');
            redirecionar('listar.php');
        }
    }
}

$titulo = 'Editar professor';
$edicao = true;
$acao   = 'editar.php?id=' . $id;
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Editar professor</h2>
    <?php require __DIR__ . '/formulario.php'; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
