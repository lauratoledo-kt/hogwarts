-- ============================================================
-- Dados de exemplo para o dashboard da diretoria.
-- Execute depois de sql/dashboard.sql.
-- Pode ser executado de novo sem duplicar alunos (INSERT IGNORE pula e-mails existentes).
-- Senha dos alunos novos: definida conforme a equipe (veja o README)
-- As datas são espalhadas pelos últimos ~4 meses, para a linha do tempo ter forma.
-- ============================================================

USE hogwarts;

-- casa_id: 1 Grifinória, 2 Sonserina, 3 Corvinal, 4 Lufa-Lufa
INSERT IGNORE INTO alunos (nome, email, senha_hash, casa_id, ano, varinha, status, criado_em) VALUES
    -- Grifinória
    ('Rafael Vento Forte',   'rafael.vento@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 1, 'Carvalho, 29 cm, pena de fênix', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Helena Brasa',         'helena.brasa@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 2, 'Mogno, 33 cm, coração de dragão', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Otávio Espada',        'otavio.espada@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 3, 'Freixo, 31 cm, crina de unicórnio', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Isadora Leoa',         'isadora.leoa@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 5, 'Acácia, 26 cm, pena de fênix', 'formado',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Caio Ferrolho',        'caio.ferrolho@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 6, 'Azevinho, 30 cm, fio de dragão', 'formado',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Bianca Trovão',        'bianca.trovao@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 4, 'Cerejeira, 28 cm, pena de fênix', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Lorenzo Chamas',       'lorenzo.chamas@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 7, 'Teixo, 35 cm, coração de dragão', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Marina Coragem',       'marina.coragem@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 2, 'Pinheiro, 24 cm, crina de unicórnio', 'trancado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Diego Escudeiro',      'diego.escudeiro@hogwarts.exemplo.edu.br', '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 1, 'Carvalho, 27 cm, fio de dragão', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Júlia Estandarte',     'julia.estandarte@hogwarts.exemplo.edu.br', '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 1, 3, 'Azevinho, 32 cm, pena de fênix', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    -- Sonserina
    ('Ícaro Veneno',         'icaro.veneno@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 2, 'Ébano, 25 cm, escama de basilisco', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Morgana Ferro',        'morgana.ferro@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 4, 'Teixo, 28 cm, fio de thestral', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Tomás Sombra',         'tomas.sombra@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 1, 'Ébano, 23 cm, pelo de demiguise', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Lilian Gelo',          'lilian.gelo@hogwarts.exemplo.edu.br',      '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 6, 'Azevinho, 29 cm, fio de thestral', 'formado',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Rodrigo Cobra',        'rodrigo.cobra@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 3, 'Mogno, 31 cm, escama de basilisco', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Yasmin Corvo',         'yasmin.corvo@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 5, 'Teixo, 30 cm, pena de fênix', 'trancado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Fábio Ardil',          'fabio.ardil@hogwarts.exemplo.edu.br',      '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 7, 'Ébano, 34 cm, coração de dragão', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Beatriz Mantra',       'beatriz.mantra@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 2, 'Freixo, 26 cm, fio de thestral', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Caetano Nevoeiro',     'caetano.nevoeiro@hogwarts.exemplo.edu.br', '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 2, 4, 'Carvalho, 28 cm, escama de basilisco', 'ativo',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    -- Corvinal
    ('Sofia Equação',        'sofia.equacao@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 1, 'Cerejeira, 24 cm, pena de coruja', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Gabriel Lógica',       'gabriel.logica@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 2, 'Bétula, 31 cm, fio de dragão', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Laís Astrolábio',      'lais.astrolabio@hogwarts.exemplo.edu.br',  '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 3, 'Freixo, 27 cm, pena de coruja', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Henrique Nuvem',       'henrique.nuvem@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 5, 'Pinheiro, 29 cm, pena de coruja', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Clara Pergaminho',     'clara.pergaminho@hogwarts.exemplo.edu.br', '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 6, 'Bétula, 26 cm, pena de fênix', 'formado',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Rafaela Eclipse',      'rafaela.eclipse@hogwarts.exemplo.edu.br',  '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 7, 'Cerejeira, 25 cm, crina de unicórnio', 'formado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Davi Enigma',          'davi.enigma@hogwarts.exemplo.edu.br',      '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 4, 'Teixo, 30 cm, pena de coruja', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Manuela Estrela',      'manuela.estrela@hogwarts.exemplo.edu.br',  '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 1, 'Azevinho, 22 cm, pena de coruja', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Théo Orbe',            'theo.orbe@hogwarts.exemplo.edu.br',        '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 3, 2, 'Carvalho, 33 cm, fio de dragão', 'trancado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    -- Lufa-Lufa
    ('Maria Colheita',       'maria.colheita@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 1, 'Castanheiro, 25 cm, pelo de texugo', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Bruno Raiz',           'bruno.raiz@hogwarts.exemplo.edu.br',       '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 2, 'Faia, 29 cm, pena de fênix', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Sara Mel',             'sara.mel@hogwarts.exemplo.edu.br',         '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 3, 'Mogno, 24 cm, pelo de texugo', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Enzo Campo',           'enzo.campo@hogwarts.exemplo.edu.br',       '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 4, 'Faia, 30 cm, crina de unicórnio', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Luana Panela',         'luana.panela@hogwarts.exemplo.edu.br',     '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 5, 'Castanheiro, 27 cm, pelo de texugo', 'formado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Fernando Trigo',       'fernando.trigo@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 6, 'Azevinho, 28 cm, pena de fênix', 'formado',  NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Rita Orvalho',         'rita.orvalho@hogwarts.exemplo.edu.br',    '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 7, 'Carvalho, 31 cm, pelo de texugo', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Joaquim Abelha',       'joaquim.abelha@hogwarts.exemplo.edu.br',   '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 2, 'Faia, 26 cm, crina de unicórnio', 'trancado', NOW() - INTERVAL FLOOR(RAND()*120) DAY),
    ('Eva Musgo',            'eva.musgo@hogwarts.exemplo.edu.br',        '$2y$10$xSTTMjE4AxYZ7VymOv6OAeAoUqGnV2FmtfzUHdZh8z38kcv073urm', 4, 3, 'Cerejeira, 23 cm, pelo de texugo', 'ativo',    NOW() - INTERVAL FLOOR(RAND()*120) DAY);

-- ------------------------------------------------------------
-- Avisos (professor por e-mail; NULL = diretoria)
-- ------------------------------------------------------------
INSERT INTO avisos (titulo, texto, professor_id, urgente, criado_em) VALUES
    ('Duelo de Defesa aberto', 'Inscrições abertas para o duelo de Defesa, na sala 7. Levem a varinha e o bom humor.',
        (SELECT id FROM professores WHERE email = 'ignacio.escudo@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 3 DAY),
    ('Hipogrifos fugiram', 'Os hipogrifos escaparam do cercado norte. Ninguém se aproxime sem luvas e sem avisar.',
        (SELECT id FROM professores WHERE email = 'rubio.chifrudo@hogwarts.exemplo.edu.br'), 1, NOW() - INTERVAL 1 DAY),
    ('Correspondências atrasadas', 'Há cartas acumuladas na Coruja-Correio. Retirem na sala da diretoria até sexta.',
        NULL, 0, NOW() - INTERVAL 6 DAY),
    ('Observação do eclipse', 'A aula de terça será na torre norte, com observação a partir das 23h.',
        (SELECT id FROM professores WHERE email = 'cassiopeia.estrelar@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 10 DAY),
    ('Ensaio de Feitiços dobrado', 'Esta semana haverá ensaio extra de levitação. Quem faltar perde o ponto da prática.',
        (SELECT id FROM professores WHERE email = 'teodora.fiagem@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 2 DAY),
    ('Poção do Sono: entrega urgente', 'Quem não entregar o relatório da poção até quinta receberá detenção na masmorra.',
        (SELECT id FROM professores WHERE email = 'ofelia.pociuncula@hogwarts.exemplo.edu.br'), 1, NOW() - INTERVAL 4 DAY),
    ('Ensaio sobre os Gigantes', 'Entrega do ensaio sobre a Guerra dos Gigantes até sexta, com pelo menos três fontes.',
        (SELECT id FROM professores WHERE email = 'osvaldo.historiante@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 15 DAY),
    ('Reunião extraordinária', 'Reunião dos professores na quinta, às 18h, na sala da diretoria. Presença obrigatória.',
        NULL, 1, NOW() - INTERVAL 5 DAY),
    ('Vento forte: voo adiado', 'A aula de voo foi adiada por causa do vento. Avisaremos a nova data.',
        (SELECT id FROM professores WHERE email = 'bartolomeu.varinhas@hogwarts.exemplo.edu.br'), 1, NOW() - INTERVAL 7 DAY),
    ('Gincana das Casas', 'Os pontos da gincana valem para a Taça das Casas. Confiram o quadro no salão.',
        NULL, 0, NOW() - INTERVAL 8 DAY),
    ('Colheita da lua cheia', 'Colheita noturna na estufa, às 2h. Voluntários com luvas de couro.',
        (SELECT id FROM professores WHERE email = 'gilda.folhagem@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 12 DAY),
    ('Feira de Varinhas', 'Venham conhecer novas madeiras e núcleos na feira do térreo.',
        NULL, 0, NOW() - INTERVAL 20 DAY),
    ('Baile de Inverno', 'Vestes formais obrigatórias. Duplas formadas até domingo, na sala 2.',
        NULL, 0, NOW() - INTERVAL 25 DAY),
    ('Pergaminho perdido', 'Quem encontrou o pergaminho de Transfiguração, procure a sala 3.',
        (SELECT id FROM professores WHERE email = 'bartolomeu.varinhas@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 30 DAY),
    ('Treino de Quadribol', 'Seletivas para o time da casa na quarta, no campo, às 17h.',
        (SELECT id FROM professores WHERE email = 'teodora.fiagem@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 40 DAY),
    ('Herbário atualizado', 'Novas espécies cadastradas na estufa 2. Consultem a lista antes da prova.',
        (SELECT id FROM professores WHERE email = 'gilda.folhagem@hogwarts.exemplo.edu.br'), 0, NOW() - INTERVAL 55 DAY);

-- ------------------------------------------------------------
-- Pontuação das casas (valores negativos são descontos)
-- ------------------------------------------------------------
INSERT INTO pontos_casas (casa_id, motivo, pontos, criado_em) VALUES
    (1, 'Duelo de Defesa vencido',            50, NOW() - INTERVAL 3 DAY),
    (2, 'Poção perfeita',                     40, NOW() - INTERVAL 9 DAY),
    (3, 'Resposta brilhante em Astronomia',   30, NOW() - INTERVAL 14 DAY),
    (4, 'Cuidado com as plantas',             25, NOW() - INTERVAL 2 DAY),
    (2, 'Feitiço de levitação',               20, NOW() - INTERVAL 21 DAY),
    (1, 'Vitória no Quadribol',               60, NOW() - INTERVAL 18 DAY),
    (4, 'Ajuda à horta',                      15, NOW() - INTERVAL 6 DAY),
    (3, 'Pesquisa na biblioteca',             35, NOW() - INTERVAL 27 DAY),
    (1, 'Coragem na Floresta Proibida',       30, NOW() - INTERVAL 40 DAY),
    (2, 'Astúcia numa armadilha',             45, NOW() - INTERVAL 33 DAY),
    (3, 'Enigma resolvido',                   25, NOW() - INTERVAL 12 DAY),
    (4, 'Lealdade ao colega',                 20, NOW() - INTERVAL 50 DAY),
    (2, 'Desobediência em aula',             -15, NOW() - INTERVAL 4 DAY),
    (1, 'Atraso na masmorra',                -10, NOW() - INTERVAL 16 DAY),
    (3, 'Voo acima da média',                 30, NOW() - INTERVAL 22 DAY),
    (4, 'Gentileza com novato',               18, NOW() - INTERVAL 8 DAY),
    (1, 'Ensaio de Transfiguração',           22, NOW() - INTERVAL 11 DAY),
    (2, 'Trapaça descoberta',                -20, NOW() - INTERVAL 45 DAY),
    (3, 'Ajuda na Taça de Poções',            28, NOW() - INTERVAL 60 DAY),
    (4, 'Gincana de Herbologia',              40, NOW() - INTERVAL 1 DAY),
    (1, 'Duelo final',                        70, NOW() - INTERVAL 70 DAY),
    (2, 'Discurso no Salão',                  15, NOW() - INTERVAL 5 DAY),
    (3, 'Pergunta curiosa em História',       12, NOW() - INTERVAL 13 DAY),
    (4, 'Amizade no Trato das Criaturas',     33, NOW() - INTERVAL 25 DAY);
