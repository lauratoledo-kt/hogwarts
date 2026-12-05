-- ============================================================
-- Atualização: tabela de administradores (diretoria)
-- Use este arquivo se o banco hogwarts JÁ EXISTE e você não quer
-- apagar os dados de alunos e professores.
-- Para instalações novas, use apenas sql/hogwarts.sql.
-- ============================================================

USE hogwarts;

CREATE TABLE IF NOT EXISTS administradores (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    senha_hash  VARCHAR(255) NOT NULL,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Administrador padrão: diretoria@hogwarts.exemplo.edu.br (senha definida conforme o README)
-- Só insere se o e-mail ainda não existir.
INSERT IGNORE INTO administradores (nome, email, senha_hash) VALUES
    ('Diretor Ignatius Sábio', 'diretoria@hogwarts.exemplo.edu.br',
     '$2y$10$geVyPQpREkU/Z77gTK2OkOg0lPMiW9/djESwYEtmVLVv4js98hTYO');
