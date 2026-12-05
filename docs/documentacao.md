# Documentação sistêmica — Universidade de Magia e Bruxaria de Hogwarts

**Autora:** Laura Keller Toledo (trabalho individual)

## 0. Identificação

- **Nome da universidade:** Universidade de Magia e Bruxaria de Hogwarts
- **Tema escolhido:** castelo medieval encantado, inspirado no universo de Hogwarts (casas, disciplinas, banquetes, corujas, Quadribol e um corpo docente fictício).
- **Slogan:** *"Onde o saber encontra a magia, e o castelo nunca dorme."*
- **Tecnologias:** PHP 8 (procedural), MySQL/MariaDB (XAMPP), PDO, HTML5, CSS3, SVG, JavaScript (Web Audio API).
- **Última atualização desta documentação:** 29/11/2026.

Índice:

1. Documentação da aplicação
2. Modelagem do banco de dados
3. Regras de negócio
4. Testes e auditoria
5. Análise crítica
6. Entrega (conferência do repositório)
7. Limitações conhecidas

---

## 1. Documentação da aplicação

### 1.1 Objetivo e principais funcionalidades

O sistema é um site institucional da universidade com CRUDs ligados ao MySQL e dois tipos de acesso:

- **Bruxos (alunos):** qualquer pessoa pode se matricular. O aluno entra com login e pode editar e excluir **o próprio cadastro**. A listagem é pública.
- **Diretoria (administradores):** entra por uma área separada. Contrata, edita e remove **professores**, pode **adicionar, editar e remover alunos**, **afixa, edita e remove recados** do mural, **lança e remove pontos das casas** e acompanha o **painel de indicadores** (dashboard).
- **Visitantes:** veem a página inicial, a página institucional, as listagens de alunos e professores, o mural de avisos e o Chapéu Seletor.

Os dados das páginas (cursos, casas, professores, recados, pontos) vêm do banco, então qualquer alteração feita nos CRUDs aparece no site.

| Funcionalidade | Arquivo | Descrição |
|---|---|---|
| Página inicial | `index.php` | Capa com vídeo de fundo, login rápido, cursos e casas (do banco), diferenciais e links. Som de trovões opcional (ativado por clique). |
| Página institucional | `instituicao.php` | História, missão, visão, valores, estrutura, cursos, professores (do banco), unidades e curiosidades |
| Matrícula de aluno | `alunos/cadastrar.php` | Cadastro público com validação e senha criptografada. A diretoria também cadastra alunos por esta página. |
| Login e logout de aluno | `auth/login.php`, `auth/logout.php` | Login com sessão. Após o login, a animação do Quadribol e depois o painel do castelo. |
| Animação do Quadribol | `auth/animacao.php` | Cena animada (6,5 s, com opção "Pular") exibida logo após o login do aluno |
| Painel do castelo | `painel.php` | Tela inicial do aluno logado: boas-vindas, brasão da casa e a cena do castelo com o brasão |
| Consulta de alunos | `alunos/listar.php` | Pesquisa por nome ou e-mail, filtros (casa, situação), ordenação e paginação |
| Edição de aluno | `alunos/editar.php` | O próprio aluno edita o próprio cadastro. A diretoria edita qualquer aluno. |
| Exclusão de aluno | `alunos/excluir.php` | O próprio aluno exclui a própria matrícula. A diretoria exclui qualquer aluno. Ambos com confirmação. |
| Login e logout da diretoria | `auth/admin_login.php`, `auth/admin_logout.php` | Login de administrador, separado do login de aluno |
| Consulta de professores | `professores/listar.php` | Pública. Pesquisa, filtro por disciplina, ordenação e paginação |
| Contratação de professor | `professores/cadastrar.php` | **Somente diretoria** |
| Edição de professor | `professores/editar.php` | **Somente diretoria** |
| Exclusão de professor | `professores/excluir.php` | **Somente diretoria**, com confirmação. Bloqueada se o professor tiver recados no mural. |
| Mural de avisos | `mural.php` | Lista os recados (do professor ou da diretoria). A diretoria remove recados por aqui. |
| Afixar recado | `mural_novo.php` | **Somente diretoria.** Título, recado (10 a 300 caracteres), autor (professor ou diretoria) e marca de coruja urgente (checkbox). |
| Editar recado | `mural_editar.php` | **Somente diretoria** |
| Chapéu Seletor | `chapeu.php` | Quiz de 5 perguntas que sorteia a casa do visitante, sem gravar nada no banco |
| Dashboard da diretoria | `dashboard.php` | **Somente diretoria.** Painel com indicadores: placar, Taça das Casas, censo, varinhas, Conselho dos Anciãos, Profeta Diário, Coruja Correio, Penseira (6 meses) e Dementadores (alertas). Filtro por ano letivo. |
| Pontos das casas | `pontos.php` | **Somente diretoria.** Lança pontos positivos ou negativos para uma casa, mostra os últimos 100 lançamentos e permite remover um lançamento. |
| Botão Voltar | `includes/cabecalho.php` | Volta à página anterior em todas as telas, exceto a inicial |

### 1.2 Organização e responsabilidade dos arquivos

**Configuração e funções comuns**

| Arquivo | Responsabilidade |
|---|---|
| `config/conexao.php` | Constantes de conexão e `conectar()`, que devolve um único PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES = false`). |
| `includes/funcoes.php` | `e()` (escape de saída), mensagens entre páginas (`mensagem()`, `ler_mensagem()`), `redirecionar()`, CSRF (`csrf_token()`, `campo_csrf()`, `csrf_valido()`), controle de acesso (`exigir_login()`, `exigir_admin()`, `exigir_aluno_ou_admin()`, `pode_gerenciar_aluno()`), `executar()` (prepared statement genérico), `listar_casas()`, `listar_disciplinas()`, `url_com()` e `paginacao()`. |
| `includes/validacoes.php` | Validação de aluno (`validar_aluno()`), professor (`validar_professor()`), recado (`validar_aviso()`) e lançamento de pontos (`validar_lancamento()`); auxiliares de tipo; checagem de e-mail único (`email_disponivel()`) e de chave estrangeira (`existe_registro()`); `STATUS_ALUNO`, a lista fechada `TABELAS_PERMITIDAS` e o mapa `DEPENDENCIAS`, usado por `bloqueios_exclusao()` para dizer se um registro pode ser excluído. |
| `includes/brasao.php` | Desenha o brasão de cada casa em SVG (escudo com as cores da casa e o animal símbolo). Usado no painel, no Chapéu e na cena do castelo. |
| `includes/cabecalho.php` | Início do HTML, menu (muda conforme o login), velas laterais, classes de página, CSS extra por página (`$css_extra`), botão Voltar e mensagens. Para a diretoria, o menu inclui Dashboard e Pontos. |
| `includes/rodape.php` | Fim do HTML e rodapé. |

**Páginas públicas**

| Arquivo | Responsabilidade |
|---|---|
| `index.php` | Capa com vídeo, login rápido (se não logado) ou atalho para o painel (se logado), cursos e casas do banco. |
| `instituicao.php` | Página institucional. Lista os professores vindos do banco. |
| `chapeu.php` | Quiz do Chapéu Seletor. Soma pontos por casa (desempate: Grifinória, Corvinal, Lufa-Lufa, Sonserina) e mostra o brasão. |
| `mural.php` | Lista os recados. Para a diretoria, trata também a remoção (POST). |
| `mural_novo.php` | Formulário e validação de novo recado (só diretoria). |
| `mural_editar.php` | Formulário e validação de edição de recado (só diretoria). Permite trocar o autor, o que é a forma de "reatribuir" recados antes de excluir um professor. |

**Diretoria: painel e pontos**

| Arquivo | Responsabilidade |
|---|---|
| `dashboard.php` | Consultas agregadas (`COUNT`, `SUM`, `AVG`, `GROUP BY`) para cada painel. Recebe `?ano=` (1 a 7, ou 0 para todos) e só mostra o filtro de ano nos painéis de alunos. Exige admin. |
| `pontos.php` | Lançamento e remoção de pontos. Trata a ação pelo campo oculto `acao` (`lancar` ou `excluir`). Guarda os valores digitados na sessão quando há erro, para reexibir no formulário. |
| `css/dashboard.css` | Estilo do painel e da tela de pontos, carregado só nessas páginas pelo `$css_extra`. |

**Autenticação**

| Arquivo | Responsabilidade |
|---|---|
| `auth/login.php` | Login do aluno: busca por e-mail, `password_verify()`, encerra a sessão da diretoria, `session_regenerate_id(true)` e redireciona para a animação. |
| `auth/animacao.php` | Cena do Quadribol (exige login de aluno). Após 6,5 s segue para `painel.php`. |
| `auth/logout.php` | Remove `$_SESSION['aluno']` e regenera o id da sessão. |
| `auth/admin_login.php` | Login da diretoria, na tabela `administradores`. Encerra a sessão de aluno e guarda `$_SESSION['admin']`. |
| `auth/admin_logout.php` | Remove `$_SESSION['admin']`. |

**Alunos e professores**

| Arquivo | Responsabilidade |
|---|---|
| `alunos/cadastrar.php` | Recebe o POST, valida e faz o INSERT. Aluno vai ao login; a diretoria volta à listagem. |
| `alunos/listar.php` | Lê os filtros da URL, monta o WHERE, conta, pagina e lista. Mostra "+ Adicionar aluno" e os botões de gestão conforme o perfil. |
| `alunos/editar.php` | Confere `pode_gerenciar_aluno()`, busca o registro, valida e faz o UPDATE. |
| `alunos/excluir.php` | Confere `pode_gerenciar_aluno()`, mostra a confirmação (GET) e executa o DELETE (POST). |
| `alunos/formulario.php` | HTML do formulário de aluno, usado por cadastro e edição (`$edicao` controla os campos). |
| `professores/cadastrar.php` | Exige admin, valida, faz o INSERT. |
| `professores/listar.php` | Listagem pública com pesquisa, filtro, ordenação e paginação. Botões de gestão só para a diretoria. |
| `professores/editar.php` | Exige admin, busca por id, valida, faz o UPDATE. |
| `professores/excluir.php` | Exige admin. Calcula `bloqueios_exclusao()`: se houver recados ligados, mostra o motivo e não exclui. Sem bloqueio, mostra a confirmação (GET) e executa o DELETE (POST). |
| `professores/formulario.php` | HTML do formulário de professor, usado por contratação e edição. |

**Front-end e arquivos de apoio**

| Arquivo ou pasta | Responsabilidade |
|---|---|
| `css/estilo.css` | Identidade visual base (cores vinho e ouro, cartões, tabelas, formulários, cores das casas). |
| `css/cenario.css` | Cenário: velas, vassoura como cursor, animação do Quadribol, pergaminho e efeitos do painel. |
| `css/dashboard.css` | Estilo do dashboard e da tela de pontos. |
| `js/efeitos.js` | Efeitos sonoros da capa (vento e trovões gerados por código, com a Web Audio API). Nenhum arquivo de áudio é usado. O som só começa após um clique, por exigência dos navegadores. |
| `assets/video/castelo_tempestade.mp4` | Vídeo de fundo da página inicial. |
| `assets/img/vassoura.png` | Cursor de vassoura (usado em `css/cenario.css`). |
| `assets/img/pergaminho.svg` | Textura de pergaminho. Não encontrei referência a este arquivo no código. |
| `assets/brasoes/originais/` | Imagens de referência dos brasões, de autoria da aluna. Não são usadas pelo código, que desenha os brasões em SVG (`includes/brasao.php`). |

Ordem típica de uma página interna: a página define `$raiz` e `$titulo` → carrega `includes/validacoes.php` (que carrega `funcoes.php` e `conexao.php`) → chama `exigir_login()`, `exigir_admin()` ou `exigir_aluno_ou_admin()` → chama `conectar()` → trata o POST → carrega `cabecalho.php`, o conteúdo e `rodape.php`.

### 1.3 Funcionamento dos CRUDs

**CRUD de Bruxos (alunos)**

- **Create:** `alunos/cadastrar.php`. Público (o próprio aluno se matricula). A diretoria também pode adicionar alunos pela listagem.
- **Read:** `alunos/listar.php`. Público. Pesquisa, filtros, ordenação e paginação.
- **Update:** `alunos/editar.php`. O próprio aluno edita o próprio cadastro; a diretoria edita qualquer aluno e também altera a situação da matrícula. A senha só muda se o campo for preenchido.
- **Delete:** `alunos/excluir.php`. O próprio aluno exclui a própria matrícula (e é desconectado); a diretoria exclui qualquer aluno. Em ambos os casos, o GET só mostra a confirmação e o POST executa o DELETE. Aluno não tem registros dependentes, então a exclusão nunca é bloqueada.

**CRUD de Professores**

- **Create:** `professores/cadastrar.php`. Somente diretoria.
- **Read:** `professores/listar.php`. Público.
- **Update:** `professores/editar.php`. Somente diretoria.
- **Delete:** `professores/excluir.php`. Somente diretoria. Se o professor tiver recados no mural, a tela mostra quantos recados impedem a exclusão e orienta a reatribuí-los (em `mural_editar.php`) ou removê-los antes. A regra vem de `bloqueios_exclusao()`, e o banco também recusa (FK `RESTRICT`).

**CRUD do Mural (avisos)**

- **Create:** `mural_novo.php`. Somente diretoria.
- **Read:** `mural.php`. Público.
- **Update:** `mural_editar.php`. Somente diretoria.
- **Delete:** botão "Remover" em `mural.php`, enviado por POST com token CSRF. Somente diretoria.

**Pontos das casas (lançamentos)**

- **Create:** `pontos.php` com `acao = lancar`. Somente diretoria. Valida casa, motivo e pontos (ver 1.5).
- **Read:** `pontos.php` (histórico de 100) e `dashboard.php` (Taça das Casas e Gringotes).
- **Update:** não existe. Para corrigir, remove-se o lançamento e lança-se de novo.
- **Delete:** `pontos.php` com `acao = excluir`. Somente diretoria. A confirmação é feita pelo navegador (`confirm()`).

**Controle de acesso**

- `exigir_login()` (aluno), `exigir_admin()` (diretoria) e `exigir_aluno_ou_admin()` (qualquer um dos dois) são chamadas **no topo** das páginas, antes de qualquer consulta ou saída HTML. Sem permissão, a página grava uma mensagem na sessão e redireciona para o login correspondente.
- `pode_gerenciar_aluno($id)` responde se o usuário pode mexer num aluno: sim para a diretoria, e para o aluno apenas se o id for o dele.
- Os botões Editar e Excluir da listagem só aparecem quando `pode_gerenciar_aluno()` é verdadeiro (alunos) ou quando há login da diretoria (professores). Esconder o botão não basta: as páginas de edição e exclusão também verificam o acesso.
- **Uma sessão por vez:** entrar como aluno encerra a sessão da diretoria, e entrar como diretoria encerra a sessão do aluno.

### 1.4 Como os formulários enviam os dados ao PHP

| Formulário | Página | Método | Destino (`action`) | Campos enviados | Proteções |
|---|---|---|---|---|---|
| Matrícula (aluno ou diretoria) | `alunos/cadastrar.php` | POST | `cadastrar.php` | nome, email, casa_id, ano, varinha, senha, senha_confirmacao, csrf | CSRF, validação |
| Edição de aluno | `alunos/editar.php?id=N` | POST | `editar.php?id=N` | os mesmos, mais status e senha opcional | CSRF, login, `pode_gerenciar_aluno()`, validação |
| Exclusão de aluno | `alunos/excluir.php?id=N` | POST | sem `action` (a própria URL) | csrf | login, `pode_gerenciar_aluno()`, CSRF |
| Login de aluno | `auth/login.php` | POST | `login.php` | email, senha, csrf | CSRF, `password_verify()` |
| Login da diretoria | `auth/admin_login.php` | POST | `admin_login.php` | email, senha, csrf | CSRF, `password_verify()` |
| Contratação de professor | `professores/cadastrar.php` | POST | `cadastrar.php` | nome, email, disciplina_id, anos_magisterio, csrf | admin, CSRF, validação |
| Edição de professor | `professores/editar.php?id=N` | POST | `editar.php?id=N` | os mesmos | admin, CSRF, validação |
| Exclusão de professor | `professores/excluir.php?id=N` | POST | sem `action` | csrf | admin, CSRF, `bloqueios_exclusao()` |
| Afixar recado | `mural_novo.php` | POST | `mural_novo.php` | titulo, texto, professor_id, urgente (checkbox), csrf | admin, CSRF, validação |
| Editar recado | `mural_editar.php?id=N` | POST | `mural_editar.php?id=N` | titulo, texto, professor_id, urgente (checkbox), csrf | admin, CSRF, validação |
| Remover recado | `mural.php` | POST | `mural.php` | id, csrf | admin, CSRF |
| Lançar pontos | `pontos.php` | POST | `pontos.php` | acao=`lancar`, casa_id, motivo, pontos, csrf | admin, CSRF, `validar_lancamento()` |
| Remover lançamento | `pontos.php` | POST | `pontos.php` | acao=`excluir`, id, csrf | admin, CSRF, confirmação do navegador |
| Quiz do Chapéu | `chapeu.php` | POST | `chapeu.php` | `resp[0]` a `resp[4]` (uma opção por pergunta) | validação de cada resposta contra a lista de opções |
| Pesquisa e filtros | `alunos/listar.php`, `professores/listar.php` | GET | a mesma página | q, casa, status, disciplina, ordem, pagina | listas fechadas de valores, `ctype_digit()` |
| Filtro do dashboard | `dashboard.php` | GET | a mesma página | ano | admin; valor fora de 1 a 7 vira "todos" |

Pontos de atenção:

- Os formulários têm `novalidate`: a validação do navegador é desligada e **a validação é feita só no servidor**. Os atributos `maxlength`, `min`, `max` e `type="email"` apenas ajudam o usuário.
- Todo POST passa por `csrf_valido()` antes de qualquer validação. O token é guardado na sessão (`$_SESSION['csrf']`) e enviado num campo oculto `csrf`.
- Os campos são lidos por `$_POST` ou `$_GET`, nunca por `$_REQUEST`.
- Depois de um POST com sucesso, a página faz **redirecionamento** (padrão PRG: Post/Redirect/Get). Assim, recarregar a página não reenvia o formulário. Em `pontos.php`, quando há erro, os valores digitados são guardados na sessão e reexibidos depois do redirecionamento.
- Os links de sair (`auth/logout.php`, `auth/admin_logout.php`) são GET. Veja a seção 7.

### 1.5 Como são realizadas as validações

Antes de qualquer `INSERT` ou `UPDATE`, `includes/validacoes.php` confere cada campo pelo seu tipo. As funções devolvem `['erros' => [...], 'dados' => [...]]`.

| Campo | Tipo | Regras |
|---|---|---|
| nome (aluno e professor) | texto | Obrigatório; 3 a 100 caracteres; só letras, espaços, apóstrofo, hífen e ponto; precisa começar com letra (`"12345"` é recusado) |
| e-mail | texto | Obrigatório; formato validado com `filter_var(FILTER_VALIDATE_EMAIL)`; até 120 caracteres; único na tabela |
| varinha (aluno) | texto livre | Obrigatória; até 80 caracteres; letras, números, espaços e pontuação simples; precisa ter pelo menos uma letra. Formato esperado: "Madeira, 28 cm, núcleo" (ver colunas geradas na seção 2.4) |
| casa_id (aluno) | chave estrangeira | Só dígitos; o id precisa existir em `casas` |
| disciplina_id (professor) | chave estrangeira | Só dígitos; o id precisa existir em `disciplinas` |
| ano (aluno) | inteiro | Só dígitos (`ctype_digit`), entre 1 e 7 |
| anos_magisterio (professor) | inteiro | Só dígitos, entre 0 e 200 |
| status (aluno, edição) | lista fechada | Precisa ser `ativo`, `trancado` ou `formado` |
| senha | texto sensível | Mínimo de 6 caracteres e confirmação igual. Na edição, deixar em branco mantém a senha atual. Não passa por `trim()` |
| título (recado) | texto | Obrigatório; 3 a 80 caracteres; precisa ter letras |
| recado (texto) | texto | Obrigatório; 10 a 300 caracteres; precisa ter letras |
| professor_id (recado) | chave estrangeira opcional | Vazio = recado da diretoria (grava `NULL`). Se preenchido, o id precisa existir em `professores` |
| urgente (recado) | marcação | Checkbox. Só grava `1` quando marcado; qualquer outro valor, ou ausência do campo, grava `0` |
| casa_id (pontos) | chave estrangeira | Só dígitos; o id precisa existir em `casas` |
| motivo (pontos) | texto | Obrigatório; 3 a 120 caracteres; precisa ter letras |
| pontos | inteiro | Inteiro diferente de zero, entre -500 e 500 (negativo é desconto). `filter_var(FILTER_VALIDATE_INT)` |

Tratamentos especiais:

- **Entrada em forma de array** (`nome[]=x`): `texto_limpo()` trata como vazio, então nunca aparece "Array" na tela (com a exceção do login, ver seção 4.3).
- **Número com sinal, ponto ou letras:** `ctype_digit()` recusa `-3`, `1.5` e `abc` nos ids e anos. Os pontos usam `FILTER_VALIDATE_INT`, que aceita sinal, por serem descontos.
- **Número em campo de texto:** `nome_valido()`, `texto_descritivo_valido()` e as checagens dos recados e do motivo exigem pelo menos uma letra.
- **Valores fora da lista:** casa, disciplina e status inválidos geram mensagem, não são corrigidos em silêncio. (Exceção: ao cadastrar, o status é fixado em `ativo` pelo código.)

Se houver qualquer erro, o formulário mostra a lista completa de problemas e **nada é gravado**. A senha nunca volta preenchida ao formulário.

### 1.6 Como o PDO se conecta e executa operações no MySQL

**Conexão** (`config/conexao.php`)

```php
function conectar(): PDO
{
    static $pdo = null;               // uma única conexão por requisição
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORTA . ';dbname=' . DB_NOME . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // erros viram exceções
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // linhas como array associativo
            PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statements reais do MySQL
        ]);
    } catch (PDOException $erro) {
        http_response_code(500);
        exit('Não foi possível conectar ao banco de dados. ...');     // sem detalhes do servidor
    }
    return $pdo;
}
```

**Execução** (`includes/funcoes.php`, função `executar()`)

```php
function executar(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);                                  // 1. prepara a consulta (sem valores)
    foreach ($params as $chave => $valor) {
        $stmt->bindValue($chave, $valor,                          // 2. liga cada valor a um placeholder
            is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();                                             // 3. executa
    return $stmt;
}
```

Uso típico:

```php
$aluno  = executar($pdo, 'SELECT id, nome FROM alunos WHERE id = :id', [':id' => $id])->fetch();   // uma linha
$lista  = executar($pdo, 'SELECT id, nome FROM casas ORDER BY nome')->fetchAll();                  // todas
$total  = (int) executar($pdo, 'SELECT COUNT(*) FROM alunos')->fetchColumn();                      // um valor
```

- **INSERT / UPDATE / DELETE:** `executar()` sem `fetch`. O resultado é o efeito no banco.
- **Placeholders:** nomeados (`:nome`). Com `EMULATE_PREPARES = false`, o mesmo nome **não pode** aparecer duas vezes. Por isso a pesquisa usa `:q_nome` e `:q_email`.
- **Nunca** há concatenação de valor do usuário no SQL. As únicas partes montadas com texto (`{$where}`, `ORDER BY`, nome da tabela em `bloqueios_exclusao()`) vêm de fragmentos fixos do código, escolhidos por listas fechadas.
- **Consultas agregadas:** o dashboard usa `COUNT(*)`, `SUM(...)`, `COALESCE`, `AVG` e `GROUP BY`, todos com `executar()`. Quando o filtro de ano está ativo, a condição `a.ano = :ano` entra como parâmetro.
- **Erros:** com `ERRMODE_EXCEPTION`, uma falha do banco lança `PDOException`. Hoje ela não é capturada nas páginas (ver seção 7).

### 1.7 Pesquisa, filtros, ordenação e paginação

- **Pesquisa:** `LIKE :q` com `'%' . $termo . '%'`, então não é preciso digitar o nome completo. A pesquisa cobre nome **e** e-mail. Os caracteres `%`, `_` e a barra invertida são escapados pela função `escapar_like()` antes do `LIKE`, para que sejam tratados como texto comum (corrigido em 29/11/2026, ver seção 4.3).
- **Filtros:** casa e situação (alunos); disciplina (professores); ano letivo (dashboard). O filtro só entra no WHERE se o valor passar em `ctype_digit()` (id), estiver em `STATUS_ALUNO` (situação) ou estiver entre 1 e 7 (ano).
- **Ordenação:** nome A-Z, nome Z-A, mais antigo e mais recente. A URL só escolhe uma das chaves de um array fixo; o `ORDER BY` recebe o trecho desse array, nunca o texto da URL. Em caso de empate, a ordenação por data usa `id` como segundo critério.
- **Paginação:** `LIMIT :limite OFFSET :deslocamento`, com 10 alunos ou 8 professores por página. O total vem de `SELECT COUNT(*)` com os mesmos filtros. A página pedida é limitada ao máximo existente (`min($pagina, $total_pag)`).
- **Links de página:** `url_com()` mantém busca, filtros e ordenação atuais, trocando só `pagina`.
- **Mural:** não tem pesquisa nem paginação. Lista todos os recados do mais novo para o mais antigo.
- **Histórico de pontos:** os 100 lançamentos mais recentes (`LIMIT 100`), sem paginação.

### 1.8 Fluxogramas

**Fluxo de escrita** (cadastro, edição, exclusão e recados):

```mermaid
flowchart TD
    A["Usuário preenche o formulário<br/>(method=POST + campo csrf)"] --> B["PHP recebe os dados em $_POST"]
    B --> C{"Acesso permitido?<br/>exigir_login() / exigir_admin()<br/>ou pode_gerenciar_aluno()"}
    C -- "Não" --> C1["Mensagem na sessão e redirecionamento<br/>para a tela de login"]
    C -- "Sim" --> D{"Token CSRF válido?<br/>csrf_valido()"}
    D -- "Não" --> D1["Mensagem de sessão expirada<br/>(nada é gravado)"]
    D -- "Sim" --> E["Validação no servidor<br/>validar_aluno(), validar_professor(),<br/>validar_aviso() ou validar_lancamento()"]
    E --> F{"Há erros?"}
    F -- "Sim" --> F1["Lista de erros no formulário<br/>(nada é gravado)"]
    F -- "Não" --> G["executar(): prepare()<br/>bindValue() para cada valor<br/>execute()"]
    G --> H[("MySQL: INSERT, UPDATE ou DELETE<br/>alunos, professores, avisos ou pontos_casas")]
    H --> I["mensagem() grava o aviso na sessão"]
    I --> J["redirecionar() (padrão PRG)"]
    J --> K["Página de destino lê a mensagem<br/>com ler_mensagem() e exibe"]
```

**Fluxo de leitura** (pesquisa, listagem e dashboard):

```mermaid
flowchart TD
    A["Usuário pesquisa, filtra ou abre o dashboard<br/>(method=GET, ex.: ?q=ofel&ordem=antigo)"] --> B["A página lê o array GET"]
    B --> C["Listas fechadas: ordem, status e ano<br/>ctype_digit() para casa e disciplina"]
    C --> D["Monta WHERE com placeholders<br/>e o array de parâmetros"]
    D --> E[("SELECT COUNT(*) com os mesmos filtros")]
    E --> F["Calcula total de páginas,<br/>página válida e OFFSET"]
    F --> G[("SELECT ... ORDER BY ... LIMIT :limite OFFSET :deslocamento<br/>ou agregações (SUM, COUNT, AVG, GROUP BY)")]
    G --> H["fetchAll() ou fetch() devolve as linhas"]
    H --> I["Exibição com e() (htmlspecialchars)<br/>e links de página com url_com()"]
```

**Fluxo de login e sessão:**

```mermaid
flowchart TD
    A["Formulário de login (POST + csrf)"] --> B{"Credenciais válidas?<br/>password_verify()"}
    B -- "Não" --> C["Mensagem genérica na tela de login"]
    B -- "Sim" --> D["Encerra a outra sessão (unset admin ou aluno)<br/>session_regenerate_id(true)"]
    D --> E["Redireciona para auth/animacao.php<br/>(aluno) ou professores/listar.php (diretoria)"]
    E --> F["Animação do Quadribol<br/>6,5 s ou 'Pular animação'"]
    F --> G["painel.php: boas-vindas e castelo<br/>com o brasão da casa do aluno"]
```

### 1.9 Segurança (resumo)

| Recurso | Onde | Para que serve |
|---|---|---|
| Prepared statements (`prepare`, `bindValue`, `execute`) | `executar()` | Impede SQL injection |
| `ATTR_EMULATE_PREPARES = false` | `config/conexao.php` | Usa prepared statements reais do MySQL |
| `htmlspecialchars()` | `e()` | Impede XSS na saída (inclusive nos recados do mural e nos motivos dos pontos) |
| `password_hash()` / `password_verify()` | cadastro, login de aluno e da diretoria | Senhas nunca são guardadas em texto puro |
| `session_regenerate_id(true)` | login e logout | Evita fixação de sessão |
| Sessão única | `auth/login.php`, `auth/admin_login.php` | Entrar como um perfil encerra o outro |
| Token CSRF | todos os POST | Impede envios feitos a partir de outros sites |
| Controle de acesso por perfil | `exigir_login()`, `exigir_admin()`, `exigir_aluno_ou_admin()` | Protege cadastro, edição, exclusão, dashboard e pontos |
| Controle de acesso por dono | `pode_gerenciar_aluno()` | Aluno só altera ou exclui o próprio cadastro; a diretoria pode gerenciar qualquer um |
| Bloqueio de exclusão | `bloqueios_exclusao()`, mapa `DEPENDENCIAS` | Impede excluir professor com recados e casa com alunos ou lançamentos, antes de chegar ao banco |
| Confirmação de exclusão | `excluir.php` (alunos e professores), `mural.php`, `pontos.php` | GET só mostra a tela; a exclusão exige POST |
| Listas fechadas | `ordem`, `status`, `TABELAS_PERMITIDAS`, `DEPENDENCIAS` | Nenhum texto da URL vai para o SQL |
| Mensagem genérica no login | `auth/login.php`, `auth/admin_login.php` | Não revela se um e-mail está cadastrado |
| Erro de conexão sem detalhes | `config/conexao.php` | Não expõe usuário, senha ou caminhos |

---

## 2. Modelagem do banco de dados

Banco: `hogwarts` (utf8mb4, collation `utf8mb4_unicode_ci`).

Scripts, na ordem de uso:

| Script | Quando usar | Efeito |
|---|---|---|
| `sql/hogwarts.sql` | Instalação nova | Apaga e recria as tabelas básicas (casas, disciplinas, alunos, professores, administradores, avisos) e insere os dados iniciais. **Apaga dados.** |
| `sql/dashboard.sql` | Depois do `hogwarts.sql` (ou em banco existente) | Adiciona as colunas geradas da varinha, `avisos.urgente` e a tabela `pontos_casas`. **Não é reexecutável**: um segundo `ALTER TABLE` falha se a coluna já existir. |
| `sql/integridade.sql` | Depois do `dashboard.sql` | Troca as ações de exclusão das FKs de `avisos` e `pontos_casas` para `RESTRICT`. **Não é reexecutável** (o `DROP FOREIGN KEY` falha na segunda vez). |
| `sql/admin.sql` | Banco existente sem a tabela de administradores | Cria a tabela e o administrador padrão, sem apagar dados. |
| `sql/avisos.sql` | Banco existente sem o mural | Cria a tabela de avisos, sem apagar dados. |
| `sql/alunos_exemplo.sql` | Opcional, para testes | Insere 8 alunos de exemplo (`INSERT IGNORE`, pode ser repetido). |
| `sql/dados_dashboard.sql` | Opcional, para testes do dashboard | Insere 37 alunos, 16 recados (com urgentes) e 24 lançamentos de pontos. Os alunos são pulados se o e-mail já existir, mas **os recados e os lançamentos são sempre inseridos de novo**. As datas são aleatórias (`RAND()`), então cada execução gera valores diferentes. |

### 2.1 Modelo lógico (diagrama entidade-relacionamento)

```mermaid
erDiagram
    CASAS ||--o{ ALUNOS : "recebe (1 casa : N alunos)"
    CASAS ||--o{ PONTOS_CASAS : "acumula (1 casa : N lançamentos)"
    DISCIPLINAS ||--o{ PROFESSORES : "é lecionada por (1 disciplina : N professores)"
    PROFESSORES |o--o{ AVISOS : "assina (0 ou 1 : N recados)"

    CASAS {
        int id PK
        varchar nome UK
        varchar cor
        varchar animal
        varchar fundador
    }
    DISCIPLINAS {
        int id PK
        varchar nome UK
        varchar departamento
    }
    ALUNOS {
        int id PK
        varchar nome
        varchar email UK
        varchar senha_hash
        int casa_id FK
        int ano
        varchar varinha
        varchar varinha_madeira "gerada"
        int varinha_comprimento "gerada"
        varchar varinha_nucleo "gerada"
        enum status
        datetime criado_em
    }
    PROFESSORES {
        int id PK
        varchar nome
        varchar email UK
        int disciplina_id FK
        int anos_magisterio
        datetime criado_em
    }
    AVISOS {
        int id PK
        varchar titulo
        varchar texto
        int professor_id FK
        tinyint urgente
        datetime criado_em
    }
    PONTOS_CASAS {
        int id PK
        int casa_id FK
        varchar motivo
        int pontos
        datetime criado_em
    }
    ADMINISTRADORES {
        int id PK
        varchar nome
        varchar email UK
        varchar senha_hash
        datetime criado_em
    }
```

`ADMINISTRADORES` não tem relacionamento com as outras tabelas: é a tabela de acesso da diretoria. Um recado sem professor (`professor_id` nulo) é um recado da diretoria. Colunas marcadas como "gerada" são calculadas pelo banco a partir de `varinha`.

### 2.2 Chaves primárias e estrangeiras

| Tabela | Chave primária (PK) | Chaves estrangeiras (FK) | Chaves únicas (UK) |
|---|---|---|---|
| `casas` | `id` | — | `nome` |
| `disciplinas` | `id` | — | `nome` |
| `alunos` | `id` | `casa_id` → `casas.id` (`fk_alunos_casa`, sem `ON DELETE`, ou seja `RESTRICT`) | `email` |
| `professores` | `id` | `disciplina_id` → `disciplinas.id` (`fk_professores_disciplina`, `RESTRICT`) | `email` |
| `avisos` | `id` | `professor_id` → `professores.id` (`fk_avisos_professor`, `RESTRICT` após `integridade.sql`) | — |
| `pontos_casas` | `id` | `casa_id` → `casas.id` (`fk_pontos_casa`, `RESTRICT` após `integridade.sql`) | — |
| `administradores` | `id` | — | `email` |

Todas as PKs são `INT AUTO_INCREMENT`.

### 2.3 Relacionamentos e cardinalidades

| Relacionamento | Cardinalidade | Como é garantido |
|---|---|---|
| `casas` → `alunos` | 1 casa para N alunos; cada aluno tem exatamente 1 casa | `alunos.casa_id NOT NULL` + FK `RESTRICT` |
| `casas` → `pontos_casas` | 1 casa para N lançamentos; cada lançamento pertence a 1 casa | `pontos_casas.casa_id NOT NULL` + FK `RESTRICT` |
| `disciplinas` → `professores` | 1 disciplina para N professores; cada professor leciona exatamente 1 disciplina | `professores.disciplina_id NOT NULL` + FK `RESTRICT` |
| `professores` → `avisos` | 1 professor para N recados; cada recado tem 0 ou 1 professor (0 = diretoria) | `avisos.professor_id` anulável + FK `RESTRICT` |
| `administradores` ↔ demais | Sem relacionamento | Acesso por sessão, não por FK |

Observação: o modelo é 1:N em todos os casos. Se um aluno cursar várias disciplinas, será preciso uma tabela associativa (ver seção 2.8).

### 2.4 Dicionário de dados

**Tabela `casas`** — as quatro casas (tabela de apoio)

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| nome | VARCHAR(40) | NOT NULL, UNIQUE | Grifinória, Sonserina, Corvinal ou Lufa-Lufa |
| cor | VARCHAR(7) | NOT NULL | Cor hexadecimal usada na interface (`#rrggbb`) |
| animal | VARCHAR(40) | NOT NULL | Animal símbolo |
| fundador | VARCHAR(80) | NOT NULL | Nome do fundador |

**Tabela `disciplinas`** — cursos oferecidos

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| nome | VARCHAR(80) | NOT NULL, UNIQUE | Nome da disciplina |
| departamento | VARCHAR(80) | NOT NULL | Departamento responsável |

**Tabela `alunos`** — bruxos matriculados

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| nome | VARCHAR(100) | NOT NULL | Nome completo (3 a 100 caracteres, validado na aplicação) |
| email | VARCHAR(120) | NOT NULL, UNIQUE | E-mail de login |
| senha_hash | VARCHAR(255) | NOT NULL | Hash gerado por `password_hash()` (cabe o formato bcrypt de 60 caracteres e futuros algoritmos) |
| casa_id | INT | NOT NULL, FK → `casas.id` | Casa do aluno |
| ano | INT | NOT NULL | Ano letivo (1 a 7; validado na aplicação) |
| varinha | VARCHAR(80) | NOT NULL | Descrição da varinha, no formato "Madeira, 28 cm, núcleo" |
| varinha_madeira | VARCHAR(80) | GERADA, STORED | Texto antes da primeira vírgula de `varinha` (`dashboard.sql`) |
| varinha_comprimento | INT | GERADA, STORED | Primeiro número encontrado em `varinha`, em cm (`dashboard.sql`) |
| varinha_nucleo | VARCHAR(80) | GERADA, STORED | Texto depois da última vírgula de `varinha` (`dashboard.sql`) |
| status | ENUM('ativo','trancado','formado') | NOT NULL, DEFAULT 'ativo' | Situação da matrícula (a diretoria e o próprio aluno podem alterar na edição) |
| criado_em | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Data do cadastro (usada na ordenação e na Penseira) |

Atenção: as colunas geradas dependem do formato da varinha. Uma varinha escrita sem vírgulas (por exemplo, "Azevinho") faz a coluna de núcleo repetir o próprio texto, e uma varinha sem número deixa o comprimento vazio (`NULL`). O formulário mantém o formato sugerido no `placeholder`, mas não o exige.

**Tabela `professores`** — corpo docente

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| nome | VARCHAR(100) | NOT NULL | Nome (3 a 100 caracteres, validado na aplicação) |
| email | VARCHAR(120) | NOT NULL, UNIQUE | E-mail de contato |
| disciplina_id | INT | NOT NULL, FK → `disciplinas.id` | Disciplina que leciona |
| anos_magisterio | INT | NOT NULL, DEFAULT 0 | Anos de experiência (0 a 200; validado na aplicação) |
| criado_em | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Data da contratação (usada na ordenação) |

**Tabela `avisos`** — recados do mural

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| titulo | VARCHAR(80) | NOT NULL | Título do recado (3 a 80 caracteres, validado na aplicação) |
| texto | VARCHAR(300) | NOT NULL | Corpo do recado (10 a 300 caracteres, validado na aplicação) |
| professor_id | INT | NULL, FK → `professores.id`, `RESTRICT` | Professor que assina o recado. `NULL` = assinado pela diretoria |
| urgente | TINYINT(1) | NOT NULL, DEFAULT 0 | Marca de "coruja correio" (aparece no painel). A diretoria marca pelo checkbox em `mural_novo.php` e `mural_editar.php`. Os recados de exemplo de `dados_dashboard.sql` já vêm marcados |
| criado_em | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Data de afixação (ordem do mural e do Profeta Diário) |

**Tabela `pontos_casas`** — pontuação das casas

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| casa_id | INT | NOT NULL, FK → `casas.id`, `RESTRICT` | Casa que recebeu ou perdeu pontos |
| motivo | VARCHAR(120) | NOT NULL | Motivo do lançamento (3 a 120 caracteres, validado na aplicação) |
| pontos | INT | NOT NULL | Valor do lançamento. Positivo premia; negativo é desconto (-500 a 500, validado na aplicação) |
| criado_em | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Data do lançamento (usada no Gringotes e no histórico) |

**Tabela `administradores`** — acesso da diretoria

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Identificador |
| nome | VARCHAR(100) | NOT NULL | Nome do administrador |
| email | VARCHAR(120) | NOT NULL, UNIQUE | E-mail de acesso |
| senha_hash | VARCHAR(255) | NOT NULL | Hash da senha |
| criado_em | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Data de criação |

Dados iniciais:

- `sql/hogwarts.sql`: 4 casas, 8 disciplinas, 8 professores, 4 recados de exemplo e 1 administrador.
- `sql/alunos_exemplo.sql` (opcional): 8 alunos de exemplo, dois por casa, com uma situação "trancado" e uma "formado".
- `sql/dados_dashboard.sql` (opcional): 37 alunos, 16 recados e 24 lançamentos de pontos, para o dashboard ter forma.
- Administrador padrão para testes: `diretoria@hogwarts.exemplo.edu.br`. A senha não fica no repositório: defina-a conforme o README. **Troque a senha antes de qualquer uso real.**

### 2.5 Por que as tabelas foram estruturadas dessa maneira

- **Casas e disciplinas em tabelas próprias:** são listas fixas que aparecem em vários lugares (formulários, filtros, páginas, Chapéu, pontos). Guardar o nome da casa em cada aluno repetiria texto e permitiria grafias diferentes para a mesma casa. Com a FK, a cor e o animal ficam em um único lugar.
- **Alunos e professores separados:** têm campos e regras diferentes (professor não tem casa nem varinha; aluno não tem disciplina) e perfis de acesso diferentes.
- **Administradores em tabela própria:** a diretoria entra por um login separado do aluno. Assim, um aluno nunca ganha poder de administrador por um campo mal protegido.
- **Recados em tabela própria com FK opcional:** o recado existe independentemente do professor. Como o autor pode ser um professor ou a diretoria, `professor_id` aceita `NULL`, o que dispensa uma tabela separada para a diretoria.
- **Pontos em tabela própria (`pontos_casas`):** cada lançamento é um fato com data e motivo. Guardar só um total por casa perderia o histórico e impediria o Gringotes e a remoção de um lançamento errado. O total da Taça é calculado com `SUM()`, sem duplicar o valor.
- **Colunas geradas da varinha:** em vez de criar tabelas para madeira e núcleo, o banco separa o texto sozinho. O formulário não muda, e os valores não podem ficar fora de sincronia com `varinha`.
- **Senha em `senha_hash`, não em `senha`:** o nome do campo deixa claro que ele guarda um resultado de hash, nunca a senha digitada.
- **`status` como ENUM:** só três valores são possíveis e o próprio banco recusa qualquer outro.
- **`criado_em` com valor padrão:** a data é preenchida pelo banco, não pelo formulário, então não pode ser falsificada.

### 2.6 Como o banco evita informações inconsistentes

| Mecanismo | Onde | O que impede |
|---|---|---|
| PK em todas as tabelas | todas | Registros duplicados e sem identificação |
| UNIQUE em `email` | alunos, professores, administradores | Dois cadastros com o mesmo e-mail na mesma tabela |
| UNIQUE em `nome` | casas, disciplinas | Duas casas ou disciplinas com o mesmo nome |
| FK `alunos.casa_id` → `casas.id` | banco | Aluno em casa inexistente |
| FK `professores.disciplina_id` → `disciplinas.id` | banco | Professor em disciplina inexistente |
| FK `avisos.professor_id` → `professores.id` | banco | Recado assinado por professor inexistente |
| FK `pontos_casas.casa_id` → `casas.id` | banco | Lançamento para casa inexistente |
| `RESTRICT` em `avisos` e `pontos_casas` | banco (`integridade.sql`) | Excluir um professor com recados, ou uma casa com lançamentos, é recusado |
| NOT NULL nos campos obrigatórios | banco | Registros incompletos |
| ENUM em `status` | banco | Situação fora da lista |
| Colunas geradas da varinha | banco (`dashboard.sql`) | Divergência entre o texto e as partes usadas no painel |
| Validação antes do INSERT/UPDATE | `includes/validacoes.php` | Dados fora da regra de negócio (intervalos, formato, tamanho) |
| `bloqueios_exclusao()` | `includes/validacoes.php` | Mostra ao usuário, em português, por que a exclusão não pode acontecer, antes de a FK recusar |
| `ctype_digit()` nos ids e números | validações | Valores como `1.5`, `-3` ou `abc` em campos inteiros |
| Transação implícita por comando | PDO | Cada comando é gravado de uma vez ou não é gravado |

Limite importante: as regras de intervalo (ano 1 a 7, anos de magistério 0 a 200, tamanho do recado, pontos entre -500 e 500) existem **só na aplicação**. Um acesso direto ao banco (phpMyAdmin) pode gravar valores fora da faixa. Por isso a seção 2.8 sugere CHECK constraints.

Também existe uma pequena janela entre a checagem de e-mail (SELECT) e o INSERT. Se dois cadastros com o mesmo e-mail chegarem ao mesmo tempo, o UNIQUE do banco barra o segundo, mas a aplicação ainda não captura esse erro (ver seção 4.3).

### 2.7 O que acontece quando um registro relacionado é excluído

| Ação | Resultado |
|---|---|
| Excluir um **aluno** (pelo próprio aluno ou pela diretoria) | Remove só o aluno. Nenhuma tabela aponta para `alunos`, então não há efeito em cascata nem bloqueio. |
| Excluir um **professor** com **recados** | **Recusado.** A tela mostra "Há N recado(s) do mural ligado(s) a este registro" e orienta a reatribuir (trocar o autor em `mural_editar.php`) ou remover os recados antes. O banco também recusa (`RESTRICT`). |
| Excluir um **professor** sem recados | Remove o professor. Nenhum outro dado é afetado. |
| Excluir uma **casa** com alunos ou lançamentos | **Recusado.** Pelo banco (erro 1451, FK `RESTRICT`). A aplicação ainda não tem tela de exclusão de casas, então isso só acontece por fora do sistema (phpMyAdmin). A página também não captura a exceção, então quem vê o erro é o servidor, não uma mensagem amigável. |
| Excluir uma **disciplina** com professores | **Recusado**, pelo mesmo motivo (FK `RESTRICT`, sem tela de exclusão). |
| Excluir um **lançamento de pontos** | Remove só o lançamento. A Taça das Casas recalcula o total na próxima carga, porque é uma soma (`SUM`). |
| Excluir um **recado** | Remove só o recado (ninguém aponta para `avisos`). |

Histórico: antes de `integridade.sql`, a FK de `avisos` era `ON DELETE SET NULL`, então excluir um professor transferia silenciosamente os recados para a diretoria. A mudança para `RESTRICT` foi feita para que essa decisão seja explícita: quem exclui precisa dizer o que fazer com cada recado. Da mesma forma, a FK de `pontos_casas` era `ON DELETE CASCADE`, o que apagaria o histórico de pontos da casa sem aviso. Ambas estão em `RESTRICT` desde `integridade.sql`.

Alternativas descartadas:

- `ON DELETE CASCADE` em `alunos → casas` apagaria os alunos junto com a casa, o que é perigoso.
- `ON DELETE SET NULL` em `alunos.casa_id` exigiria tornar a coluna anulável, e um aluno sem casa quebraria a regra RN5.

### 2.8 Melhorias possíveis na modelagem

1. **Tabela associativa `matriculas` (aluno × disciplina, N:N):** hoje cada aluno tem uma casa e não cursa disciplinas. Uma tabela `matriculas(aluno_id, disciplina_id, PK composta)` permitiria que cada aluno tivesse várias disciplinas e notas.
2. **CHECK constraints:** `ano BETWEEN 1 AND 7`, `anos_magisterio BETWEEN 0 AND 200`, `pontos BETWEEN -500 AND 500`, e o tamanho mínimo do recado. O MariaDB do XAMPP aceita CHECK, e a regra passa a valer também no banco.
3. **Consolidar as ações de exclusão em `hogwarts.sql`:** `integridade.sql` corrige as FKs depois, mas uma instalação nova feita só com `hogwarts.sql` e `dashboard.sql` deixa `avisos` como `SET NULL` até rodar o `integridade.sql`. Escrever `RESTRICT` direto no script de criação evitaria a diferença entre instalações.
4. **Scripts reexecutáveis:** `dashboard.sql` e `integridade.sql` usam `ALTER TABLE` sem verificar se a mudança já existe. Usar `IF NOT EXISTS` (quando suportado) ou um controle de versão do schema evita erro na segunda execução.
5. **Unicidade do e-mail entre perfis:** o mesmo e-mail pode estar em `alunos`, `professores` e `administradores`. Uma tabela `usuarios` com um campo `perfil` resolveria isso e centralizaria o login.
6. **Auditoria:** a parte 2 pede auditoria. Uma tabela `log_acoes(id, usuario, acao, tabela, registro_id, data)` registraria quem alterou ou excluiu cada registro, principalmente agora que a diretoria edita alunos e remove lançamentos.
7. **Destaque de urgentes no mural:** o campo `avisos.urgente` já pode ser marcado pela diretoria, mas `mural.php` ainda não destaca os recados urgentes. Só o painel os mostra.
8. **Índices para o crescimento:** índice em `alunos(nome)`, `alunos(criado_em)`, `avisos(criado_em)` e `pontos_casas(casa_id, criado_em)`. O dashboard filtra e agrupa por esses campos, e com muitos dados o índice faz diferença. Uma pesquisa com `LIKE '%termo%'` não usa índice, então ela continuaria lendo a tabela inteira.
9. **Colunas de auditoria simples:** `atualizado_em DATETIME ON UPDATE CURRENT_TIMESTAMP` em alunos, professores e avisos.
10. **Tamanho do `senha_hash`:** `VARCHAR(255)` já está pronto para hashes mais longos.

---

## 3. Regras de negócio

Cinco regras específicas desta universidade. Para cada uma: descrição e justificativa, arquivos e tabelas envolvidos, como é aplicada e como verificar.

### RN1 — Cada bruxo tem um único e-mail de matrícula, e a senha é guardada protegida

- **Descrição e justificativa:** o e-mail é o identificador de login do aluno. Dois bruxos com o mesmo e-mail impediriam que um deles entrasse, e uma senha em texto puro seria um risco se o banco vazasse. A senha precisa ter pelo menos 6 caracteres.
- **Arquivos e tabelas:** `alunos/cadastrar.php`, `alunos/editar.php`, `includes/validacoes.php` (`validar_aluno()`, `email_disponivel()`), `auth/login.php`; tabela `alunos` (`email` UNIQUE, `senha_hash`).
- **Como é aplicada:** `validar_aluno()` confere formato, tamanho e unicidade do e-mail, e a confirmação da senha. Se houver erro, nada é gravado. Depois, `password_hash()` gera o `senha_hash`. Na edição, deixar a senha em branco mantém o hash atual.
- **Como verificar:**
  1. Matricular um aluno com um e-mail já usado. Esperado: "Este e-mail já está cadastrado."
  2. Matricular com senha de 5 caracteres. Esperado: "A senha deve ter pelo menos 6 caracteres."
  3. No phpMyAdmin, `SELECT senha_hash FROM alunos`. Esperado: valores começando por `$2y$`.

### RN2 — Cada bruxo cuida da própria matrícula; a diretoria cuida de todas

- **Descrição e justificativa:** a matrícula é pessoal. Um aluno não pode alterar a varinha, a casa ou a senha de outro, nem excluir a matrícula de outro. A diretoria, por ser a administração, precisa poder corrigir ou remover qualquer matrícula (por exemplo, um cadastro feito por engano).
- **Arquivos e tabelas:** `alunos/editar.php`, `alunos/excluir.php`, `alunos/listar.php` (links condicionais), `includes/funcoes.php` (`exigir_aluno_ou_admin()`, `pode_gerenciar_aluno()`); tabela `alunos` (`id`).
- **Como é aplicada:** `pode_gerenciar_aluno($id)` devolve verdadeiro se houver login da diretoria ou se o id for o do aluno logado. Se não, o sistema recusa e volta à listagem. Na listagem, Editar e Excluir só aparecem nas linhas permitidas. Quando um aluno edita o próprio cadastro, o nome e o e-mail da sessão são atualizados.
- **Como verificar:**
  1. Entrar como o aluno A e abrir `alunos/editar.php?id=<id de outro aluno>`. Esperado: "Você só pode editar o seu próprio cadastro."
  2. Na listagem, conferir que só a linha do aluno logado tem os links Editar e Excluir.
  3. Entrar como diretoria e conferir que Editar e Excluir aparecem em todas as linhas, e que a edição de outro aluno funciona.

### RN3 — Somente a diretoria contrata, altera e remove professores, gerencia o mural e lança pontos

- **Descrição e justificativa:** o corpo docente, os recados oficiais e a pontuação das casas são decisões da administração. Um aluno não pode criar, alterar ou remover um professor, um recado ou um lançamento de pontos. Também não pode excluir um professor que ainda assina recados: a diretoria precisa decidir o destino deles antes.
- **Arquivos e tabelas:** `professores/cadastrar.php`, `professores/editar.php`, `professores/excluir.php` (com `bloqueios_exclusao()`), `professores/listar.php` (botões condicionais), `mural_novo.php`, `mural_editar.php`, `mural.php` (remoção), `pontos.php`, `dashboard.php`, `auth/admin_login.php`, `auth/admin_logout.php`, `includes/funcoes.php` (`exigir_admin()`), `includes/validacoes.php` (`bloqueios_exclusao()`); tabelas `administradores`, `professores`, `avisos` e `pontos_casas`.
- **Como é aplicada:** as páginas chamam `exigir_admin()` antes de qualquer consulta, e a remoção de recado e de lançamento verifica a sessão da diretoria antes do DELETE. A exclusão de professor passa por `bloqueios_exclusao()` e, se houver recados, mostra o motivo em vez de excluir. A sessão da diretoria (`$_SESSION['admin']`) é separada da do aluno, e entrar como aluno encerra a da diretoria.
- **Como verificar:**
  1. Sem login, abrir `professores/cadastrar.php`. Esperado: redirecionamento para `auth/admin_login.php` com o aviso "Esta área é restrita à diretoria."
  2. Entrar como aluno e abrir `pontos.php` ou `dashboard.php`. Esperado: o mesmo redirecionamento.
  3. Entrar pela diretoria e tentar excluir um professor que tem recado. Esperado: a tela de exclusão mostra "não pode ser excluído" com o número de recados.
  4. Entrar pela diretoria. Esperado: aparecem "+ Contratar professor", Editar e Excluir na listagem, "+ Afixar novo recado" no mural, e Dashboard e Pontos no menu.

### RN4 — O ciclo de estudos tem sete anos, e o magistério é medido em anos inteiros de 0 a 200

- **Descrição e justificativa:** o curso de Hogwarts tem sete anos letivos; um aluno do 8º ano é um erro de cadastro. Para professores, o campo serve de referência de experiência; 200 anos é um limite de sanidade para pegar erros de digitação. O painel usa o mesmo intervalo como filtro de ano letivo.
- **Arquivos e tabelas:** `includes/validacoes.php` (`inteiro_entre()`, `validar_aluno()`, `validar_professor()`), `dashboard.php` (filtro de ano); tabelas `alunos.ano` e `professores.anos_magisterio` (INT).
- **Como é aplicada:** `inteiro_entre()` aceita só dígitos (`ctype_digit()`), sem sinal, ponto ou vírgula, e dentro do intervalo. Ano 1 a 7; anos 0 a 200. No dashboard, um ano fora de 1 a 7 vira "todos os anos".
- **Como verificar:**
  1. Cadastrar aluno com ano `8`. Esperado: "O ano deve ser um número inteiro entre 1 e 7."
  2. Cadastrar aluno com ano `1.5` ou `-1`. Esperado: a mesma mensagem.
  3. Contratar professor com anos `-3`. Esperado: "Os anos de magistério devem ser um número inteiro entre 0 e 200."
  4. No dashboard, abrir `dashboard.php?ano=8`. Esperado: o painel mostra todos os alunos.

### RN5 — Todo bruxo pertence a uma das quatro casas, e todo professor leciona uma disciplina existente

- **Descrição e justificativa:** a casa é o vínculo central do aluno (brasão, cena do castelo, Chapéu Seletor, Taça das Casas). Um aluno sem casa, ou em uma casa inventada, quebra a identidade da universidade. O mesmo vale para a disciplina de um professor, que aparece nos cursos da página inicial. Os pontos também precisam ser de uma casa existente, senão a Taça ficaria sem sentido.
- **Arquivos e tabelas:** `alunos/cadastrar.php`, `alunos/editar.php`, `professores/cadastrar.php`, `professores/editar.php`, `pontos.php`, `includes/validacoes.php` (`existe_registro()`, `validar_lancamento()`); tabelas `alunos` (`casa_id` FK), `professores` (`disciplina_id` FK), `pontos_casas` (`casa_id` FK), `casas`, `disciplinas`.
- **Como é aplicada:** a aplicação confere com `existe_registro()` se o id existe na tabela de apoio, antes do INSERT. A FK no banco é a segunda barreira, e a exclusão de casa com alunos ou lançamentos é recusada (`RESTRICT`). A situação do aluno só aceita `ativo`, `trancado` ou `formado` (lista fechada em `STATUS_ALUNO` e ENUM no banco).
- **Como verificar:**
  1. Cadastrar aluno com casa `abc` ou um id inexistente. Esperado: "Escolha uma casa válida."
  2. No phpMyAdmin, tentar `INSERT INTO alunos ... casa_id = 999`. Esperado: erro de chave estrangeira.
  3. No phpMyAdmin, tentar excluir uma casa que tem alunos. Esperado: erro 1451 (FK).
  4. Na edição do aluno, conferir que o campo "Situação da matrícula" só aceita os três valores do select.

---

## 4. Testes e auditoria

### 4.1 Protocolo dos seis testes práticos

Os testes 1 a 5 usam o navegador (`http://localhost/hogwarts/`). Os dados são fictícios e devem ser removidos depois da execução. Cada linha de "Resultado obtido" deve ser preenchida após a execução real, e a evidência é um print de tela ou a saída de uma consulta.

| # | Tipo | Passos | Resultado esperado | Resultado obtido | Evidência |
|---|---|---|---|---|---|
| T1 | Cadastro de aluno | Em `alunos/cadastrar.php`: nome "Aluno Teste Um", e-mail `teste.aluno@exemplo.com`, casa Corvinal, ano 2, varinha "Videira, 25 cm, pena de fênix", senha `123456`, confirmação igual. Enviar. | Redireciona para `auth/login.php` com "Matrícula realizada!". No banco, nova linha em `alunos` com `status = 'ativo'`, `senha_hash` começando por `$2y$`, e `varinha_madeira = 'Videira'`, `varinha_comprimento = 25`, `varinha_nucleo = 'pena de fênix'`. | *(preencher)* | *(print da mensagem + consulta)* |
| T2 | Cadastro de professor (contratação) | Entrar como diretoria. Em `professores/cadastrar.php`: nome "Docente Teste Dois", e-mail `teste.docente@exemplo.com`, disciplina Astronomia, anos 5. Enviar. | Redireciona para `professores/listar.php` com "Professor contratado com sucesso!". Nova linha em `professores`. | *(preencher)* | *(print)* |
| T3 | Edição | Logado como "Aluno Teste Um", abrir "Meu perfil", trocar a varinha para "Carvalho, 30 cm, pena de fênix" e salvar. | Mensagem "Cadastro atualizado com sucesso." e `varinha` alterada no banco, com `varinha_comprimento` recalculado para 30. A senha continua a mesma (campo em branco). | *(preencher)* | *(print antes/depois)* |
| T4 | Exclusão | Logado como "Aluno Teste Um", clicar em Excluir. Conferir a tela de confirmação. Clicar em "Sim, excluir". | Antes do POST, a tela só mostra a confirmação e nada é apagado. Depois, mensagem "Matrícula excluída..." e linha removida de `alunos`. A sessão é encerrada. | *(preencher)* | *(print da confirmação + consulta)* |
| T5 | Pesquisa e filtros | Em `professores/listar.php`, pesquisar "ofel" e depois filtrar por disciplina "Poções" e ordenar por "Nome (Z-A)". | Pesquisa "ofel": 1 professor encontrado ("Ofélia Pociúncula"), mensagem "1 professor(es) encontrado(s)". Filtro e ordenação mantidos nos links. | *(preencher)* | *(print)* |
| T6 | Dados inválidos | Em `alunos/cadastrar.php`: nome `12345`, casa `abc`, ano `1.5`, varinha `12345`, senha `123`. Enviar. | Formulário volta com a lista de erros, sem gravação. | Ver 4.2 (validação executada em modo leitura) | print do formulário com erros |

### 4.2 Resultados já obtidos

Para o **teste T6** e para a análise de busca, foram executados scripts PHP em **modo somente leitura**, usando as mesmas funções do sistema (`validar_aluno()`, `validar_professor()`) e consultas `SELECT`. Nenhum dado foi gravado. Estes resultados foram obtidos em 21/11/2026. Desde então, as mensagens de validação de aluno e professor não mudaram.

Saída para o teste T6 (validação de dados inválidos):

```
== aluno: nome 12345, casa abc, ano 1.5, varinha 12345
  - O nome deve conter apenas letras, espaços, apóstrofo, hífen ou ponto (não pode ser só números).
  - Escolha uma casa válida.
  - O ano deve ser um número inteiro entre 1 e 7.
  - A descrição da varinha deve ter letras (e pode ter números, vírgulas e hífens). Não pode ser só números.
  total de erros: 4

== aluno: e-mail inválido, senha curta, ano 9
  - Informe um e-mail válido.
  - O ano deve ser um número inteiro entre 1 e 7.
  - A senha deve ter pelo menos 6 caracteres.
  total de erros: 3

== professor: anos -3, disciplina 1.5, nome 12345
  - O nome deve conter apenas letras, espaços, apóstrofo, hífen ou ponto (não pode ser só números).
  - Escolha uma disciplina válida.
  - Os anos de magistério devem ser um número inteiro entre 0 e 200.
  total de erros: 3
```

Resultado: T6 **conforme o esperado**. Os erros aparecem e o INSERT não é executado.

Os testes T1 a T5 dependem de navegador e de capturas de tela. Eles estão no protocolo acima e **ainda precisam ser executados e preenchidos**.

**Verificações de leitura de código (não executadas)** para o que foi adicionado em 29/11/2026:

- Recados: com `validar_aviso()`, um título de um caractere ou um recado de 5 caracteres devem ser recusados, e um recado sem professor deve gravar `professor_id = NULL`.
- Lançamentos: com `validar_lancamento()`, `0`, `501` e `motivo` só com números devem ser recusados.
- Integridade: excluir um professor com recado deve mostrar o bloqueio, e a FK deve recusar o DELETE mesmo se a checagem da aplicação for ignorada.
- Urgente (testado em 29/11/2026 sem banco, com `validar_aviso()`): `urgente = '1'` resulta em `1`, campo ausente resulta em `0`, e `'sim'` resulta em `0`. A gravação no banco ainda não foi testada.

### 4.3 Desafio: falha encontrada no sistema

**Falha: curingas do LIKE não eram escapados na pesquisa.** *Corrigida em 29/11/2026 com a função `escapar_like()`, em `includes/funcoes.php`, usada em `alunos/listar.php` e `professores/listar.php`. A descrição abaixo fica como registro do problema encontrado.*

- **Onde:** `alunos/listar.php` (linhas que montam `$params[':q_nome']` e `$params[':q_email']`) e `professores/listar.php` (mesmo padrão).
- **Como ocorre:** o termo digitado é envolvido em `%...%` e vai direto para o `LIKE`. Mas `%` e `_` são curingas do SQL: `%` significa "qualquer sequência" e `_` significa "qualquer caractere". Eles não são tratados como texto comum.
- **Evidência (consulta somente leitura, banco local com 1 aluno):**

```
termo '_' -> sistema (LIKE sem escape) retorna 1
termo '%' -> sistema (LIKE sem escape) retorna 1
termo 'zzzqqq' -> sistema (LIKE sem escape) retorna 0
total de alunos: 1
registros que contêm '_' de fato: 0
```

- **Consequências:**
  - Pesquisar `_` ou `%` retorna registros que não contêm esses caracteres. Isso é um resultado errado.
  - Pesquisar `%` lista todos os registros; o usuário acha que a busca funciona.
  - Não é uma vulnerabilidade de injeção (o valor continua como parâmetro), mas é um erro de comportamento que afeta a confiança nos resultados.
- **Solução:** escapar os curingas antes de montar o `%...%`. O MySQL usa a barra invertida como escape padrão do `LIKE`:

```php
/** Escapa os curingas do LIKE para que sejam tratados como texto comum. */
function escapar_like(string $texto): string
{
    return addcslashes($texto, '%_\\');
}

// em alunos/listar.php e professores/listar.php:
$params[':q_nome']  = '%' . escapar_like($q) . '%';
$params[':q_email'] = '%' . escapar_like($q) . '%';
```

Depois da correção, a consulta com `_` deve retornar 0 neste banco. Verificação no banco pendente: na data da correção, o MySQL do XAMPP estava parado. Foram testadas só as funções, sem acesso ao banco: `escapar_like('_')` retorna `\_`, e `escapar_like('%')` retorna `\%`.

**Falhas secundárias encontradas pela leitura do código** (não reproduzidas no navegador; todas continuam no código em 29/11/2026):

1. **Login com e-mail em forma de array.** Em `auth/login.php`, o e-mail é lido com `(string) ($_POST['email'] ?? '')`. Se o campo vier como `email[]=x`, o PHP emite *Warning: Array to string conversion* e usa a palavra `array` na consulta. Não há injeção, mas o aviso pode aparecer na tela e contradiz o tratamento dado aos outros campos. Correção: usar `texto_limpo($_POST, 'email')`, como a diretoria já faz.
2. **Cadastros simultâneos com o mesmo e-mail.** Entre o `email_disponivel()` e o INSERT existe uma pequena janela. O UNIQUE do banco recusa o segundo registro, mas a `PDOException` não é capturada, e o usuário vê uma página de erro do servidor. Correção: envolver o INSERT em `try/catch` e checar o código `23000` (violação de chave única), mostrando "Este e-mail já está cadastrado".
3. **Logout por link GET.** `auth/logout.php` e `auth/admin_logout.php` encerram a sessão com um GET, então qualquer página externa com uma imagem apontando para esses endereços pode desconectar o usuário. O risco é baixo, mas o correto é fazer o logout por POST com token CSRF.
4. **Exclusão de aluno pela diretoria sem registro.** A diretoria pode excluir alunos (`alunos/excluir.php`), e a exclusão é definitiva, sem lixeira e sem registro de quem excluiu. Está protegida por login, CSRF e confirmação. Ver a melhoria de auditoria na seção 2.8.
5. **Exclusão de casa ou disciplina com erro cru.** Não há tela para isso, mas se a exclusão for feita pelo phpMyAdmin, a FK recusa e o erro 1451 é exibido sem tradução. Não há risco de dado perdido, só de mensagem confusa.

**Verificação de integridade (procedimento manual, não executado):**

1. Entrar como diretoria e criar um recado com um professor (ex.: "Ofélia Pociúncula").
2. Abrir `professores/excluir.php?id=<id da professora>`. Esperado: a tela mostra "não pode ser excluído" e não exibe o botão de confirmação.
3. Trocar o autor do recado em `mural_editar.php` para "Diretoria" e repetir o passo 2. Esperado: agora aparece a confirmação.

---

## 5. Análise crítica

> Rascunho baseado no projeto. Revise e ajuste cada resposta com a sua experiência real antes de entregar.

**5.1 Qual foi a funcionalidade mais complexa de desenvolver?**
A listagem de alunos, porque reúne vários recursos ao mesmo tempo: pesquisa em duas colunas, três filtros, quatro ordenações, paginação com `COUNT(*)` e `LIMIT/OFFSET`, e a preservação de todos esses parâmetros nos links de página. Cada parâmetro precisa de validação própria e cada placeholder precisa ter nome único, por causa do `EMULATE_PREPARES = false`. Depois, a regra "a diretoria edita qualquer aluno, o aluno só o próprio" espalhou-se por listagem, edição e exclusão, e foi centralizada em `pode_gerenciar_aluno()`. Por último, o dashboard exigiu escrever consultas agregadas que cruzam quatro tabelas, e a exclusão segura de professores exigiu decidir entre apagar, anular ou bloquear os recados.

**5.2 Qual é o maior risco de inconsistência no seu banco?**
A regra de intervalo (ano 1 a 7, anos de magistério 0 a 200, tamanho do recado, pontos entre -500 e 500) existe só no PHP. Qualquer alteração feita direto no phpMyAdmin pode gravar valores fora da faixa. Também há o risco de o e-mail existir em duas tabelas (aluno e professor), porque a unicidade é por tabela. Outro risco é a varinha ser um texto livre: as colunas geradas dependem do formato "Madeira, 28 cm, núcleo", e um texto fora desse formato gera estatísticas erradas no painel. A correção é CHECK constraints, uma tabela `usuarios` e um cadastro de varinha com campos separados.

**5.3 Por que utilizar PDO e prepared statements?**
Porque o banco recebe o SQL e os valores separadamente. O valor digitado nunca vira comando SQL, então um texto como `' OR '1'='1` é só texto. PDO também padroniza a conexão, lança exceções para erros e facilita trocar de banco. Com `bindValue()` e tipos explícitos (`PARAM_INT`), o valor chega ao MySQL com o tipo correto. No dashboard, o filtro de ano também entra como parâmetro, mesmo sendo um número, para manter um único caminho seguro.

**5.4 O que você mudaria na arquitetura do projeto?**
Separar as responsabilidades em camadas: uma camada de acesso a dados (repositórios com as consultas), uma de validação e uma de apresentação (templates). Hoje as páginas misturam SQL, regras e HTML, e o `dashboard.php` tem sozinho mais de trezentas linhas de consultas e HTML. Também centralizaria o login em uma tabela de usuários com perfis, e transformaria os redirecionamentos e mensagens em um pequeno sistema de rotas. Por fim, os scripts SQL deveriam ser um único conjunto de migrações reexecutáveis, em vez de cinco arquivos com ordem manual.

**5.5 Qual nova funcionalidade adicionaria e como ela afetaria o banco?**
Matrícula em disciplinas, com notas. Ela exigiria a tabela associativa `matriculas(aluno_id, disciplina_id, nota)` com PK composta e duas FKs. A cardinalidade passaria de 1:N para N:N, e seria preciso decidir a ação de exclusão (um aluno excluído apagaria suas matrículas com `ON DELETE CASCADE`, porque elas não têm sentido sem o aluno). O dashboard ganharia um painel de notas por casa, e a exclusão de uma disciplina passaria a ser bloqueada enquanto houver matrículas, como já acontece com professores.

---

## 6. Entrega (conferência do repositório)

| Item exigido | Situação | Onde está |
|---|---|---|
| Código PHP atualizado | Presente | `index.php`, `instituicao.php`, `painel.php`, `chapeu.php`, `mural*.php`, `dashboard.php`, `pontos.php`, `alunos/`, `professores/`, `auth/`, `includes/`, `config/` |
| Scripts SQL | Presentes | `sql/hogwarts.sql` (instalação), `sql/dashboard.sql` e `sql/integridade.sql` (schema do painel e integridade), `sql/admin.sql` e `sql/avisos.sql` (atualizações antigas), `sql/alunos_exemplo.sql` e `sql/dados_dashboard.sql` (dados de teste) |
| README.md com instruções de execução | Presente, atualizado | `README.md` |
| Documentação técnica em PDF ou README.md | Presente em Markdown e em PDF (gerado em 29/11/2026) | `docs/documentacao.md`, `docs/documentacao.pdf` |
| Diagramas | Presentes em Mermaid (três fluxogramas e o ER) | esta página, seções 1.8 e 2.1 |
| Evidências dos testes | **Pendente**: os prints ainda não foram tirados | pasta sugerida `docs/evidencias/` |
| Nome do integrante | Presente: Laura Keller Toledo (README e esta documentação) | `README.md`, `docs/documentacao.md` |

Nota sobre a porta do MySQL: o código (`config/conexao.php`) usa a porta **3307**, e o README está com 3307. Se o seu MySQL estiver em outra porta, ajuste `DB_PORTA` em `config/conexao.php`.

---

## 7. Limitações conhecidas

- A diretoria tem um único nível de acesso: quem entra como administrador gerencia professores, recados, pontos, dashboard e alunos. Não há perfis diferentes.
- O cadastro de administradores é feito direto no banco (ou pelo `sql/admin.sql`). Não há tela para isso.
- Não há recuperação de senha nem confirmação de e-mail.
- **Não há limite de tentativas no login**, então é possível testar senhas à vontade. Uma correção simples é bloquear temporariamente após várias falhas.
- Os links de sair são GET (seção 4.3, item 3).
- O login não trata `email[]` (seção 4.3, item 1).
- Erros de INSERT por e-mail duplicado não são capturados (seção 4.3, item 2).
- A exclusão de alunos pela diretoria é definitiva e não fica registrada (seção 4.3, item 4).
- **Não há tela para excluir ou editar casas e disciplinas**, nem para tratar erros de FK dessas tabelas (seção 4.3, item 5).
- **Não há edição de lançamentos de pontos**: para corrigir, remove-se e lança-se de novo. O histórico mostra só os 100 últimos.
- O dashboard recalcula tudo a cada carga, sem cache. Com muitos dados, isso fica lento; a solução seria cache ou tabelas de resumo.
- Os scripts `dashboard.sql` e `integridade.sql` não são reexecutáveis, e `dados_dashboard.sql` duplica recados e lançamentos se for rodado de novo (seção 2).
- Sessão única: entrar como um perfil encerra o outro. É uma escolha de simplicidade, não um requisito; um sistema real poderia manter as duas sessões.
- O Chapéu Seletor não grava o resultado; ele só sorteia a casa na hora.
- A animação do Quadribol dura 6,5 segundos e pode ser pulada, mas o aluno sempre passa por ela após o login.
- O som da capa só funciona depois de um clique, por exigência dos navegadores.
- As senhas da diretoria e dos alunos de exemplo não ficam em texto puro no repositório. Defini-las é obrigatório fora de testes.
- O projeto não usa framework, para deixar explícito o uso de PHP puro e PDO.

---

## Histórico de testes anteriores

Antes desta documentação, o projeto foi verificado com o PHP 8.3 do XAMPP, contra o MySQL local, por requisições HTTP reais, cobrindo: validações de aluno e professor (nomes e varinhas numéricas, casa `abc`, ano `1.5`, anos negativos, e-mail inválido), cadastro e login de aluno, bloqueio de edição de outro aluno, exigência de confirmação na exclusão, bloqueio dos recursos da diretoria sem login, login de administrador, pesquisa, filtros e paginação (página 2 sem erro), botão Voltar ausente na página inicial e `php -l` sem erros em todos os arquivos PHP. Os registros de teste foram removidos depois.

Roteiro para conferência manual no navegador:

- [ ] Abrir `index.php` e `instituicao.php` e conferir os dados vindos do banco.
- [ ] Matricular um aluno, entrar, passar pela animação, editar o próprio cadastro e excluí-lo.
- [ ] Entrar como diretoria, contratar, editar e excluir um professor (e conferir o bloqueio quando há recado).
- [ ] Afixar, editar e remover um recado no mural. Marcar um recado como urgente e conferir a Coruja Correio no dashboard.
- [ ] Pesquisar `_` nas listagens de alunos e professores. Esperado: nenhum resultado.
- [ ] Entrar como diretoria, editar e excluir um aluno de outra pessoa.
- [ ] Lançar pontos positivos e negativos, e remover um lançamento em `pontos.php`.
- [ ] Abrir o `dashboard.php` com e sem filtro de ano.
- [ ] Fazer o Chapéu Seletor e conferir a casa e o brasão.
- [ ] Sair da diretoria e conferir que os botões de gestão somem.
- [ ] Usar o botão Voltar nas telas internas.
