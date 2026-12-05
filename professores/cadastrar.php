<?php
declare(strict_types=1);

$raiz = '../';
require_once __DIR__ . '/../includes/validacoes.php';

exigir_admin($raiz); // contratar professor é restrito à diretoria

$pdo         = conectar();
$disciplinas = listar_disciplinas($pdo);
$erros       = [];
$valores     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sua sessão expirou. Envie o formulário novamente.';
    } else {
        // Validação antes de qualquer gravação
        $resultado = validar_professor($pdo, $_POST);
        $erros     = $resultado['erros'];
        $valores   = $resultado['dados'];

        if ($erros === []) {
            executar($pdo, 'INSERT INTO professores (nome, email, disciplina_id, anos_magisterio)
                            VALUES (:nome, :email, :disciplina_id, :anos_magisterio)', [
                ':nome'            => $valores['nome'],
                ':email'           => $valores['email'],
                ':disciplina_id'   => $valores['disciplina_id'],
                ':anos_magisterio' => $valores['anos_magisterio'],
            ]);

            mensagem('sucesso', 'Professor contratado com sucesso!');
            redirecionar('listar.php');
        }
    }
}

$titulo = 'Contratar professor';
$edicao = false;
$acao   = 'cadastrar.php';
require __DIR__ . '/../includes/cabecalho.php';
?>
<section class="secao">
    <h2>Contratar professor</h2>
    <?php require __DIR__ . '/formulario.php'; ?>
</section>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
