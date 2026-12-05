-- ============================================================
-- Alunos de exemplo: 2 por casa (8 no total)
-- Execute depois de sql/hogwarts.sql (ou depois de sql/admin.sql em banco existente).
-- Pode ser executado de novo sem duplicar: o INSERT IGNORE pula e-mails que já existem.
--
-- Acessos de teste (um por casa):
--   Grifinória : tiago.chamas@hogwarts.exemplo.edu.br
--   Sonserina  : dante.serpentino@hogwarts.exemplo.edu.br
--   Corvinal   : ana.estrelas@hogwarts.exemplo.edu.br
--   Lufa-Lufa  : pietra.mel@hogwarts.exemplo.edu.br
-- As senhas são guardadas criptografadas nos INSERTs abaixo. Defina-as conforme a equipe.
-- ============================================================

USE hogwarts;

-- casa_id: 1 Grifinória, 2 Sonserina, 3 Corvinal, 4 Lufa-Lufa (ordem do sql/hogwarts.sql)
INSERT IGNORE INTO alunos (nome, email, senha_hash, casa_id, ano, varinha, status) VALUES
    ('Tiago Chamas Vermelhas', 'tiago.chamas@hogwarts.exemplo.edu.br',
     '$2y$10$m.gpI6W4Wr7cK9IdzBFPteM4XFPOJky.PClb7CUiCDx4xzN.Q58Tq', 1, 2, 'Azevinho, 28 cm, pena de fênix', 'ativo'),
    ('Lívia Coragem', 'livia.coragem@hogwarts.exemplo.edu.br',
     '$2y$10$5ighxDcwkj8qoZC1uqeiEug8B5OGAiJDUoXXysZrLreZJpRHalx7y', 1, 4, 'Carvalho, 30 cm, crina de unicórnio', 'ativo'),
    ('Dante Serpentino', 'dante.serpentino@hogwarts.exemplo.edu.br',
     '$2y$10$qVhqrpSD5NP98a77yoM87uioXxG9kuRl.gMORtPwtu1ZFEOhLdXa2', 2, 3, 'Ébano, 25 cm, escama de basilisco', 'ativo'),
    ('Vera Sombria', 'vera.sombria@hogwarts.exemplo.edu.br',
     '$2y$10$5ighxDcwkj8qoZC1uqeiEug8B5OGAiJDUoXXysZrLreZJpRHalx7y', 2, 5, 'Teixo, 27 cm, fio de thestral', 'trancado'),
    ('Ana Clara Estrelas', 'ana.estrelas@hogwarts.exemplo.edu.br',
     '$2y$10$XtoMxl8/HF9aMPfdSWqbzeKnZDc.8sWSjOxL8TRvdf1piFupAO/te', 3, 1, 'Cerejeira, 24 cm, pena de coruja', 'ativo'),
    ('Bento Lógico', 'bento.logico@hogwarts.exemplo.edu.br',
     '$2y$10$5ighxDcwkj8qoZC1uqeiEug8B5OGAiJDUoXXysZrLreZJpRHalx7y', 3, 6, 'Bétula, 31 cm, fio de dragão', 'formado'),
    ('Pietra Mel', 'pietra.mel@hogwarts.exemplo.edu.br',
     '$2y$10$phY/WV0ZmVf.aYOkGyg3Ke00GBRixGSI0LLo0jcGfzyA6h/uL/2PO', 4, 2, 'Castanheiro, 26 cm, pelo de texugo', 'ativo'),
    ('Gustavo Tochinho', 'gustavo.tochinho@hogwarts.exemplo.edu.br',
     '$2y$10$5ighxDcwkj8qoZC1uqeiEug8B5OGAiJDUoXXysZrLreZJpRHalx7y', 4, 7, 'Faia, 29 cm, pena de fênix', 'ativo');
