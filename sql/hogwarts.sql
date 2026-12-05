-- ============================================================
-- Universidade de Magia e Bruxaria de Hogwarts
-- Script de criação do banco de dados e dados iniciais
-- Execute no phpMyAdmin (aba SQL) ou com: mysql -u root -p < sql/hogwarts.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS hogwarts
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hogwarts;

-- Remove as tabelas antigas para permitir reexecutar o script
DROP TABLE IF EXISTS avisos;
DROP TABLE IF EXISTS professores;
DROP TABLE IF EXISTS administradores;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS disciplinas;
DROP TABLE IF EXISTS casas;

-- ------------------------------------------------------------
-- Casas (tabela de apoio, usada no cadastro e nos filtros)
-- ------------------------------------------------------------
CREATE TABLE casas (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(40)  NOT NULL UNIQUE,
    cor       VARCHAR(7)   NOT NULL,
    animal    VARCHAR(40)  NOT NULL,
    fundador  VARCHAR(80)  NOT NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Disciplinas (cursos oferecidos)
-- ------------------------------------------------------------
CREATE TABLE disciplinas (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(80)  NOT NULL UNIQUE,
    departamento  VARCHAR(80)  NOT NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Alunos ("bruxos"): CRUD com login
-- ------------------------------------------------------------
CREATE TABLE alunos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    senha_hash    VARCHAR(255) NOT NULL,
    casa_id       INT          NOT NULL,
    ano           INT          NOT NULL,
    varinha       VARCHAR(80)  NOT NULL,
    status        ENUM('ativo', 'trancado', 'formado') NOT NULL DEFAULT 'ativo',
    criado_em     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_alunos_casa FOREIGN KEY (casa_id) REFERENCES casas (id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Professores: CRUD público
-- ------------------------------------------------------------
CREATE TABLE professores (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    nome              VARCHAR(100) NOT NULL,
    email             VARCHAR(120) NOT NULL UNIQUE,
    disciplina_id     INT          NOT NULL,
    anos_magisterio   INT          NOT NULL DEFAULT 0,
    criado_em         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_professores_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplinas (id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Administradores (diretoria): acessam o CRUD de professores
-- ------------------------------------------------------------
CREATE TABLE administradores (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    senha_hash  VARCHAR(255) NOT NULL,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Dados iniciais
-- ------------------------------------------------------------
-- Administrador padrão: diretoria@hogwarts.exemplo.edu.br (senha definida conforme o README)
-- Troque essa senha depois de testar o sistema.
INSERT INTO administradores (nome, email, senha_hash) VALUES
    ('Diretor Ignatius Sábio', 'diretoria@hogwarts.exemplo.edu.br',
     '$2y$10$geVyPQpREkU/Z77gTK2OkOg0lPMiW9/djESwYEtmVLVv4js98hTYO');

-- ------------------------------------------------------------
-- Mural de avisos (recados de professores ou da diretoria)
-- ------------------------------------------------------------
CREATE TABLE avisos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titulo        VARCHAR(80)  NOT NULL,
    texto         VARCHAR(300) NOT NULL,
    professor_id  INT          NULL,
    criado_em     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_avisos_professor FOREIGN KEY (professor_id) REFERENCES professores (id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO avisos (titulo, texto, professor_id) VALUES
    ('Prova de Poções adiada', 'A prova do segundo bimestre foi remarcada para a próxima sexta, na masmorra 3. Tragam os caldeirões limpos.', (SELECT id FROM professores WHERE email = 'ofelia.pociuncula@hogwarts.exemplo.edu.br')),
    ('Treino de voo aberto', 'Quem quiser treinar para o Quadribol deve procurar a quadra no sábado, às 7h. Levem luvas e coragem.', (SELECT id FROM professores WHERE email = 'teodora.fiagem@hogwarts.exemplo.edu.br')),
    ('Biblioteca Restrita', 'Os pedidos de autorização para a Biblioteca Restrita passam a ser aceitos na sala da diretoria, até quinta.', NULL),
    ('Estufa 4 em quarentena', 'A Gilda pediu que ninguém encoste nas plantas da estufa 4 até nova ordem. A mandrágora está de mau humor.', (SELECT id FROM professores WHERE email = 'gilda.folhagem@hogwarts.exemplo.edu.br'));

INSERT INTO casas (nome, cor, animal, fundador) VALUES
    ('Grifinória', '#7f0909', 'Leão',   'Godric Gryffindor'),
    ('Sonserina',  '#1a6b3c', 'Serpente', 'Salazar Slytherin'),
    ('Corvinal',   '#0e4d92', 'Águia',  'Rowena Ravenclaw'),
    ('Lufa-Lufa',  '#ecb939', 'Texugo', 'Helga Hufflepuff');

INSERT INTO disciplinas (nome, departamento) VALUES
    ('Poções',                              'Artes Alquímicas'),
    ('Feitiços',                            'Artes Mágicas'),
    ('Transfiguração',                      'Artes Mágicas'),
    ('Herbologia',                          'Ciências Naturais'),
    ('Defesa Contra as Artes das Trevas',   'Proteção Mágica'),
    ('História da Magia',                   'Estudos Históricos'),
    ('Astronomia',                          'Ciências Celestes'),
    ('Trato das Criaturas Mágicas',         'Criaturas e Seres');

INSERT INTO professores (nome, email, disciplina_id, anos_magisterio) VALUES
    ('Ofélia Pociúncula',   'ofelia.pociuncula@hogwarts.exemplo.edu.br',   1, 22),
    ('Teodora Fiagem',      'teodora.fiagem@hogwarts.exemplo.edu.br',      2, 15),
    ('Bartolomeu Varinhas', 'bartolomeu.varinhas@hogwarts.exemplo.edu.br', 3, 30),
    ('Gilda Folhagem',      'gilda.folhagem@hogwarts.exemplo.edu.br',      4, 11),
    ('Ignácio Escudo',      'ignacio.escudo@hogwarts.exemplo.edu.br',      5, 9),
    ('Osvaldo Historiante', 'osvaldo.historiante@hogwarts.exemplo.edu.br', 6, 40),
    ('Cassiopeia Estrelar', 'cassiopeia.estrelar@hogwarts.exemplo.edu.br', 7, 18),
    ('Rúbio Chifrudo',      'rubio.chifrudo@hogwarts.exemplo.edu.br',      8, 12);
