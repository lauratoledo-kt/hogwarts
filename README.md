# Universidade de Magia e Bruxaria de Hogwarts

Projeto final da disciplina de desenvolvimento web com **PHP** e **MySQL**.

**Integrante:** Laura Keller Toledo (trabalho individual)

**Tema da universidade:** castelo medieval encantado, inspirado no universo de Hogwarts, com as quatro casas (Grifinória, Sonserina, Corvinal e Lufa-Lufa), disciplinas mágicas e um corpo docente fictício.

Documentação completa do sistema (estrutura, banco, validações, segurança, fluxogramas e regras de negócio): [`docs/documentacao.md`](docs/documentacao.md) e a versão em PDF [`docs/documentacao.pdf`](docs/documentacao.pdf).

---

## Descrição do sistema

Site institucional da universidade com:

- **Página inicial** (`index.php`) com vídeo de fundo, login rápido, cursos e casas vindos do banco, diferenciais e links.
- **Página institucional** (`instituicao.php`) com história, missão, visão, valores, estrutura, cursos, professores (do banco), unidades e curiosidades.
- **CRUD de Bruxos (alunos):** matrícula pública, login de aluno, listagem com pesquisa, filtros, ordenação e paginação. Cada aluno edita e exclui o próprio cadastro. A diretoria pode adicionar, editar e excluir qualquer aluno.
- **CRUD de Professores:** listagem pública com pesquisa, filtro, ordenação e paginação. Contratar, editar e excluir são restritos à **diretoria** (login de administrador).
- **Mural de avisos:** recados de professores ou da diretoria. A diretoria afixa, edita e remove recados.
- **Chapéu Seletor:** quiz de 5 perguntas que descobre a casa do visitante.
- **Painel do castelo:** tela inicial do aluno logado, com o brasão da casa, após a animação do Quadribol.
- **Pontos das casas (diretoria):** lançamento e remoção de pontos positivos e negativos, com histórico.
- **Dashboard da diretoria:** indicadores do castelo (placar, Taça das Casas, censo, varinhas, professores, mural, matrículas por mês e alertas), com filtro por ano letivo.
- **Botão Voltar** em todas as telas internas.

Regra de sessão: entrar como aluno encerra a sessão da diretoria, e o contrário também.

## Tecnologias utilizadas

- PHP 8 (orientado a procedimentos, com funções separadas por responsabilidade)
- MySQL / MariaDB (via XAMPP)
- PDO com prepared statements (`prepare()`, `bindValue()`, `execute()`)
- HTML5, CSS3 e SVG (sem frameworks)
- JavaScript puro, com a Web Audio API para os efeitos sonoros da capa
- Google Fonts (MedievalSharp, Cinzel e Crimson Text) para a identidade visual

---

## Como executar

### 1. Pré-requisitos

- [XAMPP](https://www.apachefriends.org/) instalado (Apache e MySQL).

### 2. Colocar o projeto na pasta do servidor

Copie a pasta `hogwarts` para dentro de `C:\xampp\htdocs\` (Windows) ou `/Applications/XAMPP/htdocs/` (macOS).

Resultado esperado: `C:\xampp\htdocs\hogwarts\index.php`.

### 3. Criar o banco de dados

1. Abra o painel do XAMPP e inicie **Apache** e **MySQL**.
2. Acesse `http://localhost/phpmyadmin`.
3. Clique na aba **SQL**, abra o arquivo [`sql/hogwarts.sql`](sql/hogwarts.sql), copie todo o conteúdo, cole na caixa e clique em **Executar**.
4. (Opcional, recomendado para testes) Repita o passo 3 com [`sql/alunos_exemplo.sql`](sql/alunos_exemplo.sql). Ele cadastra 8 alunos de exemplo, dois por casa.

O script `sql/hogwarts.sql` cria o banco `hogwarts`, as tabelas `casas`, `disciplinas`, `alunos`, `professores`, `administradores` e `avisos`, e insere os dados iniciais (4 casas, 8 disciplinas, 8 professores, 4 recados de exemplo e 1 administrador). O script **apaga e recria** as tabelas, então todos os dados anteriores são perdidos.

Depois do `hogwarts.sql`, execute também, nesta ordem, os scripts do painel e da integridade:

5. [`sql/dashboard.sql`](sql/dashboard.sql): colunas da varinha, marca de recado urgente e tabela de pontos das casas. **Não pode ser executado duas vezes no mesmo banco.**
6. [`sql/integridade.sql`](sql/integridade.sql): regras de exclusão (recados e pontos ficam protegidos). **Também não pode ser executado duas vezes.**
7. (Opcional) [`sql/dados_dashboard.sql`](sql/dados_dashboard.sql): 37 alunos, 16 recados e 24 lançamentos de pontos para o painel ter dados. **Executar de novo duplica recados e lançamentos.**

> Já tem o banco de uma versão anterior e não quer perder os dados? Execute apenas os scripts de atualização, nesta ordem:
> 1. [`sql/admin.sql`](sql/admin.sql): cria a tabela de administradores (se ainda não existir) e o administrador padrão.
> 2. [`sql/avisos.sql`](sql/avisos.sql): cria a tabela do mural de avisos. Não apaga dados.
> 3. [`sql/dashboard.sql`](sql/dashboard.sql) e depois [`sql/integridade.sql`](sql/integridade.sql), só se ainda não foram executados neste banco.

> Alternativa pelo terminal: `mysql -u root -p < sql/hogwarts.sql`

### 4. Configurar a conexão

Abra [`config/conexao.php`](config/conexao.php). Por padrão, o XAMPP usa usuário `root` e senha vazia, então normalmente nada precisa ser alterado. Se o seu MySQL for diferente, ajuste as constantes:

```php
const DB_HOST     = '127.0.0.1';
const DB_PORTA    = 3307;
const DB_NOME     = 'hogwarts';
const DB_USUARIO  = 'root';
const DB_SENHA    = '';
```

### 5. Executar o projeto

Acesse no navegador:

```
http://localhost/hogwarts/
```

**Para testar o CRUD de alunos:** clique em **Matricular-se**, crie uma conta e depois entre com **Entrar**. Depois do login, passe pela animação do Quadribol (ou clique em "Pular animação") e veja o painel do castelo.

Contas de aluno de teste (somente se você executou `sql/alunos_exemplo.sql`):

| Casa | E-mail | Senha |
|---|---|---|
| Grifinória | `tiago.chamas@hogwarts.exemplo.edu.br` | (senha da equipe) |
| Sonserina | `dante.serpentino@hogwarts.exemplo.edu.br` | (senha da equipe) |
| Corvinal | `ana.estrelas@hogwarts.exemplo.edu.br` | (senha da equipe) |
| Lufa-Lufa | `pietra.mel@hogwarts.exemplo.edu.br` | (senha da equipe) |

As senhas dos alunos de exemplo ficam criptografadas em `sql/alunos_exemplo.sql`. Defina-as conforme a equipe.

**Para testar o CRUD de professores, o mural, os pontos e o dashboard (diretoria):** clique em **Diretoria** no menu e entre com:

- E-mail: `diretoria@hogwarts.exemplo.edu.br`
- Senha: a que você definir (veja "Definir a senha da diretoria" abaixo)

Troque essa senha antes de usar o sistema para outra coisa além de testes.

---

### Definir a senha da diretoria

A senha da diretoria não fica no repositório. Para definir a sua:

1. Gere o hash no terminal:

```bash
php -r "echo password_hash('SUA_SENHA', PASSWORD_DEFAULT);"
```

2. No phpMyAdmin, execute (trocando `HASH_GERADO` pelo resultado):

```sql
UPDATE administradores SET senha_hash = 'HASH_GERADO' WHERE email = 'diretoria@hogwarts.exemplo.edu.br';
```

## Estrutura de pastas

```
hogwarts/
├── index.php                  # página inicial (capa com vídeo e login rápido)
├── instituicao.php            # página institucional
├── painel.php                 # painel do castelo (aluno logado)
├── chapeu.php                 # Chapéu Seletor (quiz de casas)
├── mural.php                  # mural de avisos (lista e remoção pela diretoria)
├── mural_novo.php             # afixar recado (somente diretoria)
├── mural_editar.php           # editar recado (somente diretoria)
├── dashboard.php              # painel da diretoria (somente diretoria)
├── pontos.php                 # lançamento de pontos das casas (somente diretoria)
├── README.md
├── config/
│   └── conexao.php            # conexão PDO com o MySQL
├── includes/
│   ├── funcoes.php            # funções gerais (escape, CSRF, paginação, controle de acesso)
│   ├── validacoes.php         # validação de aluno, professor e recado
│   ├── brasao.php             # brasões das casas em SVG
│   ├── cabecalho.php          # início do HTML, menu, velas e botão Voltar
│   └── rodape.php             # fim do HTML
├── auth/
│   ├── login.php              # entrada do aluno
│   ├── animacao.php           # animação do Quadribol após o login
│   ├── logout.php             # saída do aluno
│   ├── admin_login.php        # entrada da diretoria
│   └── admin_logout.php       # saída da diretoria
├── alunos/
│   ├── listar.php             # consulta com pesquisa, filtros, ordenação e paginação
│   ├── cadastrar.php          # matrícula (aluno ou diretoria)
│   ├── editar.php             # edição (próprio aluno ou diretoria)
│   ├── excluir.php            # confirmação e exclusão (próprio aluno ou diretoria)
│   └── formulario.php         # formulário compartilhado (cadastro e edição)
├── professores/
│   ├── listar.php             # consulta pública com pesquisa, filtro, ordenação e paginação
│   ├── cadastrar.php          # contratação (somente diretoria)
│   ├── editar.php             # edição (somente diretoria)
│   ├── excluir.php            # exclusão com confirmação (somente diretoria)
│   └── formulario.php         # formulário compartilhado (contratação e edição)
├── css/
│   ├── estilo.css             # identidade visual
│   ├── cenario.css            # cenário, velas, animação do Quadribol
│   └── dashboard.css          # painel da diretoria e tela de pontos
├── js/
│   └── efeitos.js             # vento e trovões gerados por código (Web Audio API)
├── assets/
│   ├── video/castelo_tempestade.mp4   # vídeo de fundo da capa
│   ├── img/vassoura.png               # cursor de vassoura
│   ├── img/pergaminho.svg             # textura de pergaminho
│   └── brasoes/originais/             # imagens de referência dos brasões (não usadas pelo código)
├── sql/
│   ├── hogwarts.sql           # criação do banco e dados iniciais (apaga e recria)
│   ├── dashboard.sql          # colunas da varinha, recado urgente e pontos das casas (não reexecutar)
│   ├── integridade.sql        # exclusões protegidas por chave estrangeira (não reexecutar)
│   ├── admin.sql              # atualização: tabela de administradores
│   ├── avisos.sql             # atualização: tabela do mural de avisos
│   ├── alunos_exemplo.sql     # 8 alunos de exemplo (opcional, para testes)
│   └── dados_dashboard.sql    # dados de exemplo para o painel (opcional)
└── docs/
    ├── documentacao.md        # documentação sistêmica
    └── documentacao.pdf       # mesma documentação em PDF
```

---

## Licença e aviso

Projeto acadêmico de autoria de Laura Keller Toledo. Os nomes de casas, disciplinas e personagens são usados como referência ao universo fictício de Hogwarts. As imagens em `assets/brasoes/originais/` e o vídeo em `assets/video/` são de autoria da aluna.
