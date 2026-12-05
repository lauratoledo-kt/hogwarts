-- ============================================================
-- Mural de avisos: recados de professores (ou da diretoria)
-- Use em banco existente. Não apaga dados e pode ser executado de novo.
-- ============================================================

USE hogwarts;

CREATE TABLE IF NOT EXISTS avisos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titulo        VARCHAR(80)  NOT NULL,
    texto         VARCHAR(300) NOT NULL,
    professor_id  INT          NULL,
    criado_em     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_avisos_professor FOREIGN KEY (professor_id) REFERENCES professores (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Recados de exemplo (só entram se o mural estiver vazio)
INSERT INTO avisos (titulo, texto, professor_id)
SELECT * FROM (
    SELECT 'Prova de Poções adiada', 'A prova do segundo bimestre foi remarcada para a próxima sexta, na masmorra 3. Tragam os caldeirões limpos.', (SELECT id FROM professores WHERE email = 'ofelia.pociuncula@hogwarts.exemplo.edu.br')
    UNION ALL
    SELECT 'Treino de voo aberto', 'Quem quiser treinar para o Quadribol deve procurar a quadra no sábado, às 7h. Levem luvas e coragem.', (SELECT id FROM professores WHERE email = 'teodora.fiagem@hogwarts.exemplo.edu.br')
    UNION ALL
    SELECT 'Biblioteca Restrita', 'Os pedidos de autorização para a Biblioteca Restrita passam a ser aceitos na sala da diretoria, até quinta.', NULL
    UNION ALL
    SELECT 'Estufa 4 em quarentena', 'A Gilda pediu que ninguém encoste nas plantas da estufa 4 até nova ordem. A mandrágora está de mau humor.', (SELECT id FROM professores WHERE email = 'gilda.folhagem@hogwarts.exemplo.edu.br')
) AS exemplos
WHERE NOT EXISTS (SELECT 1 FROM avisos);
