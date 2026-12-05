<?php
declare(strict_types=1);

require_once __DIR__ . '/funcoes.php';

const STATUS_ALUNO = [
    'ativo'     => 'Ativo',
    'trancado'  => 'Trancado',
    'formado'   => 'Formado',
];

/** Tabelas que podem ser checadas pela função existe_registro (lista fechada, nunca vem do usuário). */
const TABELAS_PERMITIDAS = ['casas', 'disciplinas', 'alunos', 'professores'];

/**
 * Lê um campo de texto vindo do formulário.
 * Arrays (ex.: nome[]=x) viram string vazia, para nunca aparecer "Array" no sistema.
 */
function texto_limpo(array $dados, string $campo): string
{
    $valor = $dados[$campo] ?? '';
    return is_scalar($valor) ? trim((string) $valor) : '';
}

/** Lê uma senha sem alterar os caracteres digitados (sem trim). */
function senha_bruta(array $dados, string $campo): string
{
    $valor = $dados[$campo] ?? '';
    return is_scalar($valor) ? (string) $valor : '';
}

/**
 * Nome de pessoa: apenas letras, espaços, apóstrofo, hífen e ponto.
 * Precisa começar com letra, então "12345" ou "#Harry" são recusados.
 */
function nome_valido(string $nome): bool
{
    return preg_match("/^\\p{L}[\\p{L}\\s'.\\-]*$/u", $nome) === 1;
}

/**
 * Texto livre curto (ex.: varinha): letras, números e pontuação simples.
 * Precisa ter pelo menos uma letra, então um valor só numérico é recusado.
 */
function texto_descritivo_valido(string $texto): bool
{
    return preg_match("/^[\\p{L}\\p{N}\\s,.\\-'()]+$/u", $texto) === 1
        && preg_match('/\p{L}/u', $texto) === 1;
}

/** Verifica se um id informado existe em uma tabela de apoio. */
function existe_registro(PDO $pdo, string $tabela, int $id): bool
{
    if (!in_array($tabela, TABELAS_PERMITIDAS, true)) {
        throw new InvalidArgumentException('Tabela não permitida.');
    }
    $stmt = executar($pdo, "SELECT id FROM {$tabela} WHERE id = :id", [':id' => $id]);
    return $stmt->fetch() !== false;
}

/** Verifica se o e-mail ainda não está em uso por outro registro da mesma tabela. */
function email_disponivel(PDO $pdo, string $tabela, string $email, ?int $ignorar_id): bool
{
    if (!in_array($tabela, TABELAS_PERMITIDAS, true)) {
        throw new InvalidArgumentException('Tabela não permitida.');
    }
    $stmt = executar($pdo, "SELECT id FROM {$tabela} WHERE email = :email AND id <> :id", [
        ':email' => $email,
        ':id'    => $ignorar_id ?? 0,
    ]);
    return $stmt->fetch() === false;
}

/** Número inteiro: aceita somente dígitos (sem sinal, ponto, vírgula ou letras) dentro do intervalo. */
function inteiro_entre(string $valor, int $min, int $max): bool
{
    if (!ctype_digit($valor) || strlen($valor) > 9) {
        return false;
    }
    return (int) $valor >= $min && (int) $valor <= $max;
}

/**
 * Valida os dados de um aluno.
 * Retorna ['erros' => [...], 'dados' => [...]]. Dados inválidos nunca devem ser gravados.
 */
function validar_aluno(PDO $pdo, array $dados, bool $edicao, ?int $id = null): array
{
    $erros = [];

    $nome     = texto_limpo($dados, 'nome');
    $email    = mb_strtolower(texto_limpo($dados, 'email'));
    $casa     = texto_limpo($dados, 'casa_id');
    $ano      = texto_limpo($dados, 'ano');
    $varinha  = texto_limpo($dados, 'varinha');
    $status   = texto_limpo($dados, 'status');
    $senha    = senha_bruta($dados, 'senha');
    $confirma = senha_bruta($dados, 'senha_confirmacao');

    if ($nome === '') {
        $erros[] = 'O nome é obrigatório.';
    } elseif (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
        $erros[] = 'O nome deve ter entre 3 e 100 caracteres.';
    } elseif (!nome_valido($nome)) {
        $erros[] = 'O nome deve conter apenas letras, espaços, apóstrofo, hífen ou ponto (não pode ser só números).';
    }

    if ($email === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 120) {
        $erros[] = 'Informe um e-mail válido.';
    } elseif (!email_disponivel($pdo, 'alunos', $email, $id)) {
        $erros[] = 'Este e-mail já está cadastrado.';
    }

    if (!ctype_digit($casa) || !existe_registro($pdo, 'casas', (int) $casa)) {
        $erros[] = 'Escolha uma casa válida.';
    }

    if (!inteiro_entre($ano, 1, 7)) {
        $erros[] = 'O ano deve ser um número inteiro entre 1 e 7.';
    }

    if ($varinha === '') {
        $erros[] = 'A descrição da varinha é obrigatória.';
    } elseif (mb_strlen($varinha) > 80) {
        $erros[] = 'A descrição da varinha deve ter no máximo 80 caracteres.';
    } elseif (!texto_descritivo_valido($varinha)) {
        $erros[] = 'A descrição da varinha deve ter letras (e pode ter números, vírgulas e hífens). Não pode ser só números.';
    }

    if ($edicao && !isset(STATUS_ALUNO[$status])) {
        $erros[] = 'Escolha uma situação de matrícula válida.';
    }

    // No cadastro a senha é obrigatória; na edição, deixar em branco mantém a senha atual.
    if (!$edicao || $senha !== '' || $confirma !== '') {
        if (mb_strlen($senha) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        } elseif ($senha !== $confirma) {
            $erros[] = 'As senhas não conferem.';
        }
    }

    return [
        'erros' => $erros,
        'dados' => [
            'nome'     => $nome,
            'email'    => $email,
            'casa_id'  => ctype_digit($casa) ? (int) $casa : 0,
            'ano'      => ctype_digit($ano) ? (int) $ano : 0,
            'varinha'  => $varinha,
            'status'   => isset(STATUS_ALUNO[$status]) ? $status : 'ativo',
            'senha'    => $senha,
        ],
    ];
}

/**
 * Valida os dados de um professor.
 * Retorna ['erros' => [...], 'dados' => [...]].
 */
function validar_professor(PDO $pdo, array $dados, ?int $id = null): array
{
    $erros = [];

    $nome  = texto_limpo($dados, 'nome');
    $email = mb_strtolower(texto_limpo($dados, 'email'));
    $disc  = texto_limpo($dados, 'disciplina_id');
    $anos  = texto_limpo($dados, 'anos_magisterio');

    if ($nome === '') {
        $erros[] = 'O nome é obrigatório.';
    } elseif (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
        $erros[] = 'O nome deve ter entre 3 e 100 caracteres.';
    } elseif (!nome_valido($nome)) {
        $erros[] = 'O nome deve conter apenas letras, espaços, apóstrofo, hífen ou ponto (não pode ser só números).';
    }

    if ($email === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 120) {
        $erros[] = 'Informe um e-mail válido.';
    } elseif (!email_disponivel($pdo, 'professores', $email, $id)) {
        $erros[] = 'Este e-mail já está cadastrado para outro professor.';
    }

    if (!ctype_digit($disc) || !existe_registro($pdo, 'disciplinas', (int) $disc)) {
        $erros[] = 'Escolha uma disciplina válida.';
    }

    if (!inteiro_entre($anos, 0, 200)) {
        $erros[] = 'Os anos de magistério devem ser um número inteiro entre 0 e 200.';
    }

    return [
        'erros' => $erros,
        'dados' => [
            'nome'            => $nome,
            'email'           => $email,
            'disciplina_id'   => ctype_digit($disc) ? (int) $disc : 0,
            'anos_magisterio' => ctype_digit($anos) ? (int) $anos : 0,
        ],
    ];
}

/**
 * Valida um recado do mural.
 * professor_id vazio significa recado da diretoria (null).
 * Retorna ['erros' => [...], 'dados' => [...]].
 */
function validar_aviso(PDO $pdo, array $dados): array
{
    $erros = [];

    $titulo = texto_limpo($dados, 'titulo');
    $texto  = texto_limpo($dados, 'texto');
    $prof   = texto_limpo($dados, 'professor_id');
    // Checkbox: só entra como "1" quando marcado; qualquer outro valor vira "não urgente".
    $urgente = texto_limpo($dados, 'urgente') === '1' ? 1 : 0;

    if ($titulo === '') {
        $erros[] = 'O título é obrigatório.';
    } elseif (mb_strlen($titulo) < 3 || mb_strlen($titulo) > 80) {
        $erros[] = 'O título deve ter entre 3 e 80 caracteres.';
    } elseif (!texto_descritivo_valido($titulo)) {
        $erros[] = 'O título deve ter letras (não pode ser só números).';
    }

    if ($texto === '') {
        $erros[] = 'O recado é obrigatório.';
    } elseif (mb_strlen($texto) < 10 || mb_strlen($texto) > 300) {
        $erros[] = 'O recado deve ter entre 10 e 300 caracteres.';
    } elseif (preg_match('/\p{L}/u', $texto) !== 1) {
        $erros[] = 'O recado deve ter texto (não pode ser só números).';
    }

    $professor_id = null;
    if ($prof !== '') {
        if (!ctype_digit($prof) || !existe_registro($pdo, 'professores', (int) $prof)) {
            $erros[] = 'Escolha um professor válido, ou deixe em branco para a diretoria.';
        } else {
            $professor_id = (int) $prof;
        }
    }

    return [
        'erros' => $erros,
        'dados' => [
            'titulo'       => $titulo,
            'texto'        => $texto,
            'professor_id' => $professor_id,
            'urgente'      => $urgente,
        ],
    ];
}

/**
 * Lançamento de pontos das casas (pontos.php).
 * Pontos: inteiro diferente de zero, entre -500 e 500 (negativo é desconto).
 * Retorna ['erros' => [...], 'dados' => [...]].
 */
function validar_lancamento(PDO $pdo, array $dados): array
{
    $erros = [];

    $casa   = texto_limpo($dados, 'casa_id');
    $motivo = texto_limpo($dados, 'motivo');
    $pontos = texto_limpo($dados, 'pontos');

    if (!ctype_digit($casa) || !existe_registro($pdo, 'casas', (int) $casa)) {
        $erros[] = 'Escolha uma casa válida.';
    }

    if ($motivo === '') {
        $erros[] = 'O motivo é obrigatório.';
    } elseif (mb_strlen($motivo) < 3 || mb_strlen($motivo) > 120) {
        $erros[] = 'O motivo deve ter entre 3 e 120 caracteres.';
    } elseif (!texto_descritivo_valido($motivo)) {
        $erros[] = 'O motivo deve ter letras e não pode ser só números.';
    }

    $valor = filter_var($pontos, FILTER_VALIDATE_INT);
    if ($valor === false || $valor === 0) {
        $erros[] = 'Os pontos devem ser um número inteiro diferente de zero.';
    } elseif (abs($valor) > 500) {
        $erros[] = 'Os pontos devem estar entre -500 e 500.';
    }

    return [
        'erros' => $erros,
        'dados' => [
            'casa_id' => ctype_digit($casa) ? (int) $casa : 0,
            'motivo'  => $motivo,
            'pontos'  => $valor === false ? 0 : $valor,
        ],
    ];
}

/**
 * Chaves estrangeiras: para cada tabela, quais tabelas e colunas apontam para ela.
 * Lista fechada no código (nunca vem do usuário).
 */
const DEPENDENCIAS = [
    'casas'       => [['alunos', 'casa_id'], ['pontos_casas', 'casa_id']],
    'disciplinas' => [['professores', 'disciplina_id']],
    'professores' => [['avisos', 'professor_id']],
    'alunos'      => [],
    'avisos'      => [],
    'pontos_casas' => [],
];

const NOME_DEPENDENTE = [
    'alunos'       => 'aluno(s)',
    'professores'  => 'professor(es)',
    'avisos'       => 'recado(s) do mural',
    'pontos_casas' => 'lançamento(s) de pontos',
];

/**
 * Motivos que impedem a exclusão de um registro por causa de chaves estrangeiras.
 * Lista vazia significa que o registro pode ser excluído.
 */
function bloqueios_exclusao(PDO $pdo, string $tabela, int $id): array
{
    if (!array_key_exists($tabela, DEPENDENCIAS)) {
        throw new InvalidArgumentException('Tabela não permitida.');
    }

    $motivos = [];
    foreach (DEPENDENCIAS[$tabela] as [$dependente, $coluna]) {
        $total = (int) executar($pdo, "SELECT COUNT(*) AS total FROM {$dependente} WHERE {$coluna} = :id", [':id' => $id])->fetch()['total'];
        if ($total > 0) {
            $motivos[] = "Há {$total} " . NOME_DEPENDENTE[$dependente] . ' ligado(s) a este registro.';
        }
    }
    return $motivos;
}
